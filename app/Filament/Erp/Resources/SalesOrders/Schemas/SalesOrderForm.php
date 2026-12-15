<?php

namespace App\Filament\Erp\Resources\SalesOrders\Schemas;

use App\Enums\SalesOrderStatus;
use App\Support\Sequence;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SalesOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('order_number')
                    ->label('Order #')
                    ->required()
                    ->unique(ignoreRecord: true)
                    // Human-readable sequential ids like the prototype (SO-8004 ...)
                    ->default(fn () => Sequence::next('SO', 'sales_orders', 'order_number', 8000)),
                TextInput::make('customer')
                    ->required()
                    ->maxLength(255),
                DatePicker::make('order_date')
                    ->default(now()->toDateString()),
                TextInput::make('total')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('$'),
                Select::make('status')
                    ->options(SalesOrderStatus::class)
                    ->default(SalesOrderStatus::Pending)
                    ->required(),
            ]);
    }
}
