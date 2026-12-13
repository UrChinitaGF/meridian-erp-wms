<?php

namespace App\Filament\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

// Standard edit page: delete action in the header.
abstract class BaseEditRecord extends EditRecord
{
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
