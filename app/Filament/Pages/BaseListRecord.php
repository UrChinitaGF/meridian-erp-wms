<?php

namespace App\Filament\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

// Standard list page: create action in the header. List pages that must NOT
// offer creation (audit trail, WMS order queue) stay on plain ListRecords.
abstract class BaseListRecord extends ListRecords
{
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
