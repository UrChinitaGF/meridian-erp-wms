<?php

namespace App\Filament\Erp\Resources\Products;

use App\Filament\Erp\Resources\Products\Pages;
use App\Filament\Erp\Resources\Products\Schemas\ProductForm;
use App\Filament\Erp\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

// [MIGRATION-TARGET] prototype "inventory" collection -> Product model
class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Inventory';
    }

    public static function getNavigationLabel(): \Illuminate\Contracts\Support\Htmlable|string
    {
        return 'Inventory';
    }

    public static function getNavigationIcon(): BackedEnum|\Illuminate\Contracts\Support\Htmlable|string|null
    {
        return Heroicon::OutlinedCubeTransparent;
    }
    public static function form(Schema $schema): Schema
    {
        return ProductForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
