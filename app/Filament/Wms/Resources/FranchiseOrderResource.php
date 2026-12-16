<?php

namespace App\Filament\Wms\Resources;

use App\Filament\Wms\Resources\FranchiseOrder\Pages;
use App\Filament\Wms\Resources\FranchiseOrder\Schemas\FranchiseOrderForm;
use App\Filament\Wms\Resources\FranchiseOrder\Tables\FranchiseOrdersTable;
use App\Models\FranchiseOrder;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class FranchiseOrderResource extends Resource
{
    protected static ?string $model = FranchiseOrder::class;

    public static function getNavigationGroup(): ?string
    {
        return 'Ordering';
    }

    public static function getNavigationLabel(): string
    {
        return 'Franchise Orders';
    }

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-shopping-bag';
    }

    public static function form(Schema $schema): Schema
    {
        return FranchiseOrderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FranchiseOrdersTable::configure($table);
    }

    // [CRITICAL] Branch and franchise users only ever see their own
    // branch's franchise orders (server-side scoping, not UI hiding).
    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();

        $user = auth()->user();
        if ($user && in_array($user->role, [\App\Enums\UserRole::BranchUser, \App\Enums\UserRole::Franchise])) {
            $query->where('branch_id', $user->branch_id);
        }

        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Wms\Resources\FranchiseOrder\Pages\ListFranchiseOrders::route('/'),
            'create' => \App\Filament\Wms\Resources\FranchiseOrder\Pages\CreateFranchiseOrder::route('/create'),
            'edit' => \App\Filament\Wms\Resources\FranchiseOrder\Pages\EditFranchiseOrder::route('/{record}/edit'),
        ];
    }
}