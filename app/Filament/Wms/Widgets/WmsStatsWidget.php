<?php

namespace App\Filament\Wms\Widgets;

use App\Enums\BranchOrderStatus;
use App\Models\Branch;
use App\Models\BranchOrder;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

// [MIGRATION-TARGET] prototype WMS dashboard stats -> Filament stats widget
class WmsStatsWidget extends StatsOverviewWidget
{
    // [CRITICAL] Render eagerly — same reason as the ERP widgets: the current
    // Livewire bundle cannot resolve the lazy-island trigger.
    // Future update: drop this once the vendor JS ships `__lazyLoad`.
    protected static ?bool $isLazyLoaded = false;

    protected function getStats(): array
    {
        $user = auth()->user();
        $isBranchUser = $user->isBranchUser();

        // [CRITICAL] Reads are always LIVE from the ERP database, scoped to
        // the branch for branch users (invariant §6.1).
        $orders = BranchOrder::query()
            ->when($isBranchUser, fn ($q) => $q->where('branch_id', $user->branch_id));

        $outstanding = $isBranchUser
            ? (float) ($user->branch?->outstanding_balance ?? 0)
            : (float) Branch::query()->sum('outstanding_balance');

        return [
            Stat::make('Pending Proof', (clone $orders)->where('status', BranchOrderStatus::PendingProof)->count()),
            Stat::make('Under Review', (clone $orders)->where('status', BranchOrderStatus::UnderReview)->count()),
            Stat::make('Verified Orders', (clone $orders)->where('status', BranchOrderStatus::Verified)->count()),
            Stat::make(
                $isBranchUser ? 'My Outstanding Balance' : 'Total Branch Outstanding',
                '$' . number_format($outstanding, 2),
            ),
        ];
    }
}
