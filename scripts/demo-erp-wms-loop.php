<?php

// Demo: the full ERP <-> WMS loop on the real stack.
// Run:  php scripts/demo-erp-wms-loop.php
// (database must be seeded: php artisan migrate:fresh --seed)

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Enums\Severity;
use App\Models\ActivityLog;
use App\Models\Branch;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Services\OrderingService;
use App\Services\ReconciliationService;

$branch = Branch::where('code', 'BR-402')->firstOrFail();   // BGC Flagship Store
$product = Product::where('sku', 'SKU-1005')->firstOrFail(); // USB-C Hub, $49.99 x150

echo "== BEFORE ==\n";
echo "ERP inventory : {$product->sku} {$product->name} — stock {$product->stock}, price \${$product->price}\n";
echo "Branch credit : {$branch->code} {$branch->name} — outstanding \${$branch->outstanding_balance} / limit \${$branch->credit_limit}\n\n";

// 1) WMS places an order (guards run inside a transaction: stock + credit)
$order = app(OrderingService::class)->placeBranchOrder($branch->id, $product->id, 10);

echo "== WMS: BRANCH ORDER PLACED ==\n";
echo "Order     : {$order->order_number} — {$order->items} @ \${$order->unit_price} = \${$order->total} ({$order->status->value})\n";
$branch->refresh();
echo "Write-back: outstanding -> \${$branch->outstanding_balance} (+\${$order->total})\n\n";

// 2) ERP verifies payment (ONE transaction: stock + SO + credit + audit + notification)
$salesOrder = app(ReconciliationService::class)->verifyPayment($order);

echo "== ERP: PAYMENT VERIFIED (reconciliation transaction) ==\n";
$product->refresh();
$branch->refresh();
echo "Write 1/4 : stock {$product->sku} -> {$product->stock} (deducted {$order->qty})\n";
echo "Write 2/4 : {$salesOrder->order_number} — customer '{$salesOrder->customer}', status {$salesOrder->status->value}, source {$salesOrder->source}\n";
echo "Write 3/4 : outstanding -> \${$branch->outstanding_balance} (credit settled)\n";

$audit = ActivityLog::query()->latest('id')->first();
echo "Write 4/4 : audit [{$audit->severity->value}] {$audit->actor}: {$audit->event}\n\n";

echo "== SALES ORDERS IN ERP (source = WMS rows are reconciliation outputs) ==\n";
foreach (SalesOrder::orderBy('id')->get(['order_number', 'customer', 'total', 'status', 'source']) as $so) {
    echo sprintf("  %-8s %-22s \$%9.2f  %-10s %s\n", $so->order_number, $so->customer, (float) $so->total, $so->status->value, $so->source);
}

$wmsAuditCount = ActivityLog::where('role', 'Branch User')->count();
echo "\nAudit entries from WMS writes (role 'Branch User', severity Medium): {$wmsAuditCount}\n";
