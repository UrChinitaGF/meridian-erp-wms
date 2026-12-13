<?php

namespace App\Filament\Components;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

// Standard table toolbar: bulk delete group.
class TableDefaults
{
    public static function bulkDeleteToolbar(): array
    {
        return [
            BulkActionGroup::make([
                DeleteBulkAction::make(),
            ]),
        ];
    }
}
