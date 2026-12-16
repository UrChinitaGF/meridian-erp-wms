<?php

namespace App\Services;

use App\Enums\BranchOrderStatus;
use App\Models\BranchOrder;
use App\Models\Product;
use App\Support\Sequence;
use Illuminate\Support\Facades\DB;

class OrderingService
{
    public function __construct(
        private InventoryService $inventory,
        private CreditService $credit,
        private AuditLogger $audit,
    ) {}

    // [CRITICAL] Branch order placement (prototype handleOrderSubmit).
    // The guards are SERVER-SIDE and ATOMIC, evaluated on locked rows inside
    // one transaction (invariant §6.2): qty <= live stock AND
    // outstanding + total <= credit_limit. Livewire-side validation is
    // convenience only and is never trusted.
    public function placeBranchOrder(int $branchId, int $productId, int $qty, ?string $proof = null): BranchOrder
    {
        return DB::transaction(function () use ($branchId, $productId, $qty, $proof) {
            $product = Product::query()->whereKey($productId)->lockForUpdate()->firstOrFail();

            $this->inventory->assertStock($product->getKey(), $qty);

            // [CRITICAL] Total is computed SERVER-SIDE from the ERP price —
            // the WMS never trusts a client-sent amount (invariant §6.1).
            $total = round((float) $product->price * $qty, 2);

            $branch = $this->credit->assertCanPlaceOrder($branchId, $total);

            $order = BranchOrder::create([
                'order_number' => Sequence::next('FF', 'branch_orders', 'order_number', 9000),
                'branch_id' => $branch->id,
                'product_id' => $product->id,
                'qty' => $qty,
                'items' => "{$product->name} (x{$qty})",
                'unit_price' => $product->price,
                'total' => $total,
                'proof' => $proof,
                'status' => BranchOrderStatus::PendingProof,
            ]);

            // Write-back #1: increment branch outstanding + audit log
            // (actor "Branch #xxx (WMS)", severity Medium — invariant §6.4).
            $this->credit->increaseOutstanding($branch->id, $total);
            $this->audit->logWmsWrite($branch, "Placed branch order {$order->order_number}: {$order->items}", $order);

            return $order;
        });
    }
}
