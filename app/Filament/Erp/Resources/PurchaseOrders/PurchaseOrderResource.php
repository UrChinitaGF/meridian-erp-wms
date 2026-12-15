<?php

namespace App\Filament\Erp\Resources\PurchaseOrders;

use App\Filament\Erp\Resources\PurchaseOrders\Pages;
use App\Filament\Erp\Resources\PurchaseOrders\Schemas\PurchaseOrderForm;
use App\Filament\Erp\Resources\PurchaseOrders\Tables\PurchaseOrdersTable;
use App\Models\PurchaseOrder;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

// [MIGRATION-TARGET] prototype "purchasing" collection -> PurchaseOrder + Vendor
// [TODO(v2)] Receiving (PO -> stock via InventoryService::addStock) once POs
// carry per-product line items; baseline POs are free-text like the prototype.
class PurchaseOrderResource extends Resource
{
    protected static ?string $model = PurchaseOrder::class;

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Purchasing';
    }

    public static function getNavigationLabel(): \Illuminate\Contracts\Support\Htmlable|string
    {
        return 'Purchase Orders';
    }

    public static function getNavigationIcon(): BackedEnum|\Illuminate\Contracts\Support\Htmlable|string|null
    {
        return Heroicon::OutlinedShoppingBag;
    }
    public static function form(Schema $schema): Schema
    {
        return PurchaseOrderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PurchaseOrdersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPurchaseOrders::route('/'),
            'create' => Pages\CreatePurchaseOrder::route('/create'),
            'edit' => Pages\EditPurchaseOrder::route('/{record}/edit'),
        ];
    }
}
