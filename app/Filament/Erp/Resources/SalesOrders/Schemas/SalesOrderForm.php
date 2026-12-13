<?php

namespace App\Filament\Erp\Resources\SalesOrders\Schemas;

use App\Enums\SalesOrderStatus;
use App\Filament\Components\MoneyInput;
use App\Filament\Components\StatusSelect;
use App\Models\SalesOrder;
use Filament\Forms\Components\DatePicker;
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
                    ->default(fn () => SalesOrder::nextNumber()),
                TextInput::make('customer')
                    ->required()
                    ->maxLength(255),
                DatePicker::make('order_date')
                    ->default(now()->toDateString()),
                MoneyInput::make('total'),
                StatusSelect::make(SalesOrderStatus::class, SalesOrderStatus::Pending),
            ]);
    }
}
