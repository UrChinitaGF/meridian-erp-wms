<?php

namespace App\Filament\Erp\Resources\Users\Pages;

use App\Filament\Erp\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
    public function mount(): void
    {
        // [CRITICAL] Direct page access is policy-gated — hiding the button
        // alone is never the RBAC guarantee (invariant §6.5).
        abort_unless(static::getResource()::canCreate(), 403);

        parent::mount();
    }
}
