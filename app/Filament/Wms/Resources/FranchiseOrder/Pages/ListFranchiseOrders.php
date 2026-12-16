<?php

namespace App\Filament\Wms\Resources\FranchiseOrder\Pages;

use App\Filament\Wms\Resources\FranchiseOrderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFranchiseOrders extends ListRecords
{
    protected static string $resource = FranchiseOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
