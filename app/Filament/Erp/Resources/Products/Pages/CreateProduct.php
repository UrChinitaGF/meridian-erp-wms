<?php

namespace App\Filament\Erp\Resources\Products\Pages;

use App\Filament\Erp\Resources\Products\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;
    public function mount(): void
    {
        // [CRITICAL] Direct page access is policy-gated — hiding the button
        // alone is never the RBAC guarantee (invariant §6.5).
        abort_unless(static::getResource()::canCreate(), 403);

        parent::mount();
    }
}
