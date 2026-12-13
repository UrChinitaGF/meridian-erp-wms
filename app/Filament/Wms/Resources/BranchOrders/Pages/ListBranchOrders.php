<?php

namespace App\Filament\Wms\Resources\BranchOrders\Pages;

use App\Filament\Wms\Resources\BranchOrders\BranchOrderResource;
use Filament\Resources\Pages\ListRecords;

class ListBranchOrders extends ListRecords
{
    protected static string $resource = BranchOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Intentionally no CreateAction — orders are placed from the
            // PlaceOrder page so the stock/credit guards always run.
        ];
    }
}
