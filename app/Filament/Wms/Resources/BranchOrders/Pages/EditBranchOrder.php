<?php

namespace App\Filament\Wms\Resources\BranchOrders\Pages;

use App\Filament\Wms\Resources\BranchOrders\BranchOrderResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBranchOrder extends EditRecord
{
    protected static string $resource = BranchOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
