<?php

namespace App\Filament\Components;

use Filament\Tables\Columns\TextColumn;

// Single source for money columns — and for the currency itself ('USD',
// design tokens §3.1). Labels/colors are chained by the caller.
class MoneyColumn
{
    public static function make(string $name): TextColumn
    {
        return TextColumn::make($name)
            ->money('USD')
            ->sortable();
    }
}
