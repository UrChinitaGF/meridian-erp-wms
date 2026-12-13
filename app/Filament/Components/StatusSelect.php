<?php

namespace App\Filament\Components;

use Filament\Forms\Components\Select;
use UnitEnum;

// Single source for the status-field recipe: enum-backed options, default,
// required. Forms with bespoke option sets (Users) keep a plain Select.
class StatusSelect
{
    public static function make(string $enum, UnitEnum|string|null $default = null): Select
    {
        return Select::make('status')
            ->options($enum)
            ->default($default)
            ->required();
    }
}
