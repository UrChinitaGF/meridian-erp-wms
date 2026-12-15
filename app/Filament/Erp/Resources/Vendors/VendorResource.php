<?php

namespace App\Filament\Erp\Resources\Vendors;

use App\Filament\Erp\Resources\Vendors\Pages;
use App\Filament\Erp\Resources\Vendors\Schemas\VendorForm;
use App\Filament\Erp\Resources\Vendors\Tables\VendorsTable;
use App\Models\Vendor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VendorResource extends Resource
{
    protected static ?string $model = Vendor::class;

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Purchasing';
    }

    public static function getNavigationLabel(): \Illuminate\Contracts\Support\Htmlable|string
    {
        return 'Vendors';
    }

    public static function getNavigationIcon(): BackedEnum|\Illuminate\Contracts\Support\Htmlable|string|null
    {
        return Heroicon::OutlinedBuildingOffice2;
    }
    public static function form(Schema $schema): Schema
    {
        return VendorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VendorsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVendors::route('/'),
            'create' => Pages\CreateVendor::route('/create'),
            'edit' => Pages\EditVendor::route('/{record}/edit'),
        ];
    }
}
