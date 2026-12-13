<?php

namespace App\Filament\Erp\Resources\Products\Schemas;

use App\Enums\ProductStatus;
use App\Filament\Components\MoneyInput;
use App\Filament\Components\StatusSelect;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('sku')
                    ->label('SKU')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->placeholder('SKU-1001'),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('category')
                    ->required()
                    ->maxLength(255),
                MoneyInput::make('price'),
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(0),
                StatusSelect::make(ProductStatus::class, ProductStatus::Active),
            ]);
    }
}
