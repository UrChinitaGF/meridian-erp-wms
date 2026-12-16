<?php

namespace App\Filament\Erp\Resources\Branches;

use App\Filament\Erp\Resources\Branches\Pages;
use App\Filament\Erp\Resources\Branches\Schemas\BranchForm;
use App\Filament\Erp\Resources\Branches\Tables\BranchesTable;
use App\Models\Branch;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

// [MIGRATION-TARGET] prototype "branches" collection -> Branch model
// (credit limit / outstanding ledger; WMS balances view reads this live)
class BranchResource extends Resource
{
    protected static ?string $model = Branch::class;

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Administration';
    }

    public static function getNavigationLabel(): \Illuminate\Contracts\Support\Htmlable|string
    {
        return 'Branches';
    }

    public static function getNavigationIcon(): BackedEnum|\Illuminate\Contracts\Support\Htmlable|string|null
    {
        return Heroicon::OutlinedBuildingStorefront;
    }
    public static function form(Schema $schema): Schema
    {
        return BranchForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BranchesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBranches::route('/'),
            'create' => Pages\CreateBranch::route('/create'),
            'edit' => Pages\EditBranch::route('/{record}/edit'),
        ];
    }
}
