<?php

namespace App\Filament\Erp\Resources\Vendors\Pages;

use App\Filament\Erp\Resources\Vendors\VendorResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVendor extends CreateRecord
{
    protected static string $resource = VendorResource::class;
    public function mount(): void
    {
        // [CRITICAL] Direct page access is policy-gated — hiding the button
        // alone is never the RBAC guarantee (invariant §6.5).
        abort_unless(static::getResource()::canCreate(), 403);

        parent::mount();
    }
}
