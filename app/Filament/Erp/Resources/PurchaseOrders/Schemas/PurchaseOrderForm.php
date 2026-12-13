<?php

namespace App\Filament\Erp\Resources\PurchaseOrders\Schemas;

use App\Enums\PurchaseOrderStatus;
use App\Filament\Components\MoneyInput;
use App\Filament\Components\StatusSelect;
use App\Models\PurchaseOrder;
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
                    ->default(fn () => PurchaseOrder::nextNumber()),
                Select::make('vendor_id')
                    ->relationship('vendor', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('items')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Table Frames (x50)'),
                MoneyInput::make('total'),
                StatusSelect::make(PurchaseOrderStatus::class, PurchaseOrderStatus::Pending),
            ]);
    }
}
