<?php

namespace App\Services;

use App\Enums\BranchOrderStatus;
use App\Enums\SalesOrderStatus;
use App\Models\Branch;
use App\Models\BranchOrder;
use App\Models\SalesOrder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ReconciliationService
{
    public function __construct(
        private InventoryService $inventory,
        private CreditService $credit,
        private AuditLogger $audit,
    ) {}

    // [CRITICAL] Reconciliation = prototype verifyPayment write-back (#2).
    // ONE transaction, four writes (invariant §6.3): stock deduction +
    // completed sales order (customer "Branch #xxx (BGC)") + credit
    // settlement + audit log. All four succeed together or not at all.
    public function verifyPayment(BranchOrder $order, ?User $verifier = null): SalesOrder
    {
        return DB::transaction(function () use ($order, $verifier) {
            $order = BranchOrder::lockAndFind($order->getKey());

            // Idempotency guard: never double-verify an order.
            if ($order->status === BranchOrderStatus::Verified) {
                throw new RuntimeException("Order {$order->order_number} is already verified.");
            }

            $branch = Branch::lockAndFind($order->branch_id);

            // 1/4 — deduct warehouse stock (throws if ERP stock changed since ordering)
            $this->inventory->deductStock($order->product_id, $order->qty);

            // 2/4 — completed sales order (source WMS, customer "Branch #402 (BGC)")
            $salesOrder = SalesOrder::create([
                'order_number' => SalesOrder::nextNumber(),
                'customer' => $branch->erpCustomer(),
                'order_date' => now()->toDateString(),
                'total' => $order->total,
                'status' => SalesOrderStatus::Completed,
                'source' => 'WMS',
                'branch_id' => $branch->id,
            ]);

            // 3/4 — settle branch credit
            $this->credit->settleOutstanding($branch->id, (float) $order->total);

            // 4/4 — audit log, actor "Branch #xxx (WMS)" (invariant §6.4)
            $this->audit->logWmsWrite(
                $branch,
                "Payment verified for {$order->order_number} — created {$salesOrder->order_number} ({$order->items})",
                $salesOrder,
            );

            $order->update([
                'status' => BranchOrderStatus::Verified,
                'verified_at' => now(),
            ]);

            // Notification, category "Payment" (prototype notifications parity)
            $branch->notifyBranchUsers(
                'Payment',
                "Payment proof for Order {$order->order_number} successfully verified by finance.",
            );

            return $salesOrder;
        });
    }

    // [CRITICAL] Rejection (prototype "Rejected" status): the branch's
    // outstanding balance was already increased at placement, so rejection
    // MUST release the reserved credit inside the same transaction (ledger
    // consistency) — plus audit log and Payment notification.
    public function rejectPayment(BranchOrder $order): void
    {
        DB::transaction(function () use ($order) {
            $order = BranchOrder::lockAndFind($order->getKey());

            if ($order->status === BranchOrderStatus::Verified) {
                throw new RuntimeException("Order {$order->order_number} is already verified and cannot be rejected.");
            }

            if ($order->status === BranchOrderStatus::Rejected) {
                return;
            }

            $branch = Branch::lockAndFind($order->branch_id);

            // Release the reserved credit (it was raised on placement)
            $this->credit->settleOutstanding($branch->id, (float) $order->total);

            $order->update(['status' => BranchOrderStatus::Rejected]);

            $this->audit->logWmsWrite($branch, "Payment rejected for {$order->order_number} — credit released", $order);

            $branch->notifyBranchUsers(
                'Payment',
                "Payment proof for Order {$order->order_number} was rejected by finance. Credit has been released.",
            );
        });
    }
}
