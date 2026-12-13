<?php

namespace App\Filament\Components;

use Filament\Forms\Components\TextInput;

// Single source for the money-field recipe: required, non-negative, $ prefix
// (design tokens §3.1). Labels/defaults are chained by the caller.
class MoneyInput
{
    public static function make(string $name): TextInput
    {
        return TextInput::make($name)
            ->required()
            ->numeric()
            ->minValue(0)
            ->prefix('$');
    }
}
