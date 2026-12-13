<?php

namespace App\Filament\Pages;

use Filament\Resources\Pages\CreateRecord;

// [CRITICAL] Filament 5 does not gate the /create route itself, so every
// create page gates direct access via policy in mount() (invariant §6.5).
// Single source for that gate — see the Create* pages.
abstract class BaseCreateRecord extends CreateRecord
{
    public function mount(): void
    {
        abort_unless(static::getResource()::canCreate(), 403);

        parent::mount();
    }
}
