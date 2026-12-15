<?php

namespace App\Filament\Erp\Widgets;

use App\Enums\PurchaseOrderStatus;
use App\Enums\SalesOrderStatus;
use App\Models\Branch;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

// [MIGRATION-TARGET] prototype ERP dashboard stats -> Filament stats widget
class ErpStatsWidget extends StatsOverviewWidget
{
    // [CRITICAL] Render eagerly — same reason as LatestActivityWidget: the
    // current Livewire bundle cannot resolve the lazy-island trigger, so a
    // lazy mount would depend on a fragile parent-partial roundtrip.
    // Future update: drop this once the vendor JS ships `__lazyLoad`.
    protected static ?bool $isLazyLoaded = false;

    protected function getStats(): array
    {
        $inventoryValue = (float) (Product::query()->selectRaw('COALESCE(SUM(price * stock), 0) AS v')->value('v'));
        $openSales = SalesOrder::query()->whereIn('status', [SalesOrderStatus::Pending, SalesOrderStatus::Processing])->count();
        $pendingPOs = PurchaseOrder::query()->where('status', PurchaseOrderStatus::Pending)->count();
        $creditExposure = (float) Branch::query()->sum('outstanding_balance');

        return [
            Stat::make('SKUs in Catalog', Product::count())
                ->description('Inventory value: $' . number_format($inventoryValue, 2)),
            Stat::make('Open Sales Orders', $openSales)
                ->description('Pending + Processing'),
            Stat::make('Pending Purchase Orders', $pendingPOs),
            Stat::make('Branch Credit Exposure', '$' . number_format($creditExposure, 2))
                ->description('Sum of outstanding balances'),
        ];
    }
}
