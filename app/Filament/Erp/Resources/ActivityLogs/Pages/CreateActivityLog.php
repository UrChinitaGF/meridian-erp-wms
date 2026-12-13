<?php

namespace App\Filament\Erp\Resources\ActivityLogs\Pages;

use App\Filament\Erp\Resources\ActivityLogs\ActivityLogResource;
use Filament\Resources\Pages\CreateRecord;

class CreateActivityLog extends CreateRecord
{
    protected static string $resource = ActivityLogResource::class;
    public function mount(): void
    {
        // [CRITICAL] Direct page access is policy-gated — hiding the button
        // alone is never the RBAC guarantee (invariant §6.5).
        abort_unless(static::getResource()::canCreate(), 403);

        parent::mount();
    }
}
