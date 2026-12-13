<?php

namespace App\Filament\Erp\Resources\PurchaseOrders\Pages;

use App\Filament\Erp\Resources\PurchaseOrders\PurchaseOrderResource;
use App\Filament\Pages\BaseListRecord;

class ListPurchaseOrders extends BaseListRecord
{
    protected static string $resource = PurchaseOrderResource::class;
}
