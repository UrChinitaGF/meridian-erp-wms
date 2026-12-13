<?php

namespace App\Filament\Erp\Resources\PurchaseOrders\Schemas;

use App\Enums\PurchaseOrderStatus;
use App\Support\Sequence;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PurchaseOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('po_number')
                    ->label('PO #')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->default(fn () => Sequence::next('PO', 'purchase_orders', 'po_number', 300)),
                Select::make('vendor_id')
                    ->relationship('vendor', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('items')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Table Frames (x50)'),
                TextInput::make('total')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('$'),
                Select::make('status')
                    ->options(PurchaseOrderStatus::class)
                    ->default(PurchaseOrderStatus::Pending)
                    ->required(),
            ]);
    }
}
