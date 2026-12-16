<?php

namespace App\Filament\Erp\Resources\SalesOrders;

use App\Filament\Erp\Resources\SalesOrders\Pages;
use App\Filament\Erp\Resources\SalesOrders\Schemas\SalesOrderForm;
use App\Filament\Erp\Resources\SalesOrders\Tables\SalesOrdersTable;
use App\Models\SalesOrder;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

// [MIGRATION-TARGET] prototype "sales" collection -> SalesOrder model
class SalesOrderResource extends Resource
{
    protected static ?string $model = SalesOrder::class;

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Sales';
    }

    public static function getNavigationLabel(): \Illuminate\Contracts\Support\Htmlable|string
    {
        return 'Sales Orders';
    }

    public static function getNavigationIcon(): BackedEnum|\Illuminate\Contracts\Support\Htmlable|string|null
    {
        return Heroicon::OutlinedShoppingCart;
    }
    public static function form(Schema $schema): Schema
    {
        return SalesOrderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SalesOrdersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSalesOrders::route('/'),
            'create' => Pages\CreateSalesOrder::route('/create'),
            'edit' => Pages\EditSalesOrder::route('/{record}/edit'),
        ];
    }
}
