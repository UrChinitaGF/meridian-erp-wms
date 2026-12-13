<?php

namespace App\Filament\Erp\Resources\Branches\Pages;

use App\Filament\Erp\Resources\Branches\BranchResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBranch extends CreateRecord
{
    protected static string $resource = BranchResource::class;
    public function mount(): void
    {
        // [CRITICAL] Direct page access is policy-gated — hiding the button
        // alone is never the RBAC guarantee (invariant §6.5).
        abort_unless(static::getResource()::canCreate(), 403);

        parent::mount();
    }
}
