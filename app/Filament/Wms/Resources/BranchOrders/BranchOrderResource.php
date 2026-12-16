<?php

namespace App\Filament\Wms\Resources\BranchOrders;

use App\Filament\Wms\Resources\BranchOrders\Pages;
use App\Filament\Wms\Resources\BranchOrders\Schemas\BranchOrderForm;
use App\Filament\Wms\Resources\BranchOrders\Tables\BranchOrdersTable;
use App\Models\BranchOrder;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

// [MIGRATION-TARGET] prototype WMS "orders" collection -> BranchOrder
class BranchOrderResource extends Resource
{
    protected static ?string $model = BranchOrder::class;

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Reconciliation';
    }

    public static function getNavigationLabel(): \Illuminate\Contracts\Support\Htmlable|string
    {
        return 'Branch Orders';
    }

    public static function getNavigationIcon(): BackedEnum|\Illuminate\Contracts\Support\Htmlable|string|null
    {
        return Heroicon::OutlinedClipboardDocumentList;
    }
    public static function form(Schema $schema): Schema
    {
        return BranchOrderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BranchOrdersTable::configure($table);
    }

    // [CRITICAL] Branch users only ever see their own branch's orders
    // (invariant §6.5 — scoping is server-side, not UI hiding).
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user()?->isBranchUser()) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBranchOrders::route('/'),
            'edit' => Pages\EditBranchOrder::route('/{record}/edit'),
        ];
    }
}
