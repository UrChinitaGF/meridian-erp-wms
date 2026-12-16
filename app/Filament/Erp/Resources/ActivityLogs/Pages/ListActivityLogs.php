<?php

namespace App\Filament\Erp\Resources\ActivityLogs\Pages;

use App\Filament\Erp\Resources\ActivityLogs\ActivityLogResource;
use Filament\Resources\Pages\ListRecords;

class ListActivityLogs extends ListRecords
{
    protected static string $resource = ActivityLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Intentionally no CreateAction — audit entries come from AuditLogger only.
        ];
    }
}
