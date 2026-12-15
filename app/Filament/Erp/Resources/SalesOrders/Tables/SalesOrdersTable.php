<?php

namespace App\Filament\Erp\Resources\SalesOrders\Tables;

use App\Enums\SalesOrderStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SalesOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('order_date', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->label('Order #')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer')
                    ->searchable()
                    ->sortable(),
                // WMS reconciliation auto-creates orders attributed to their branch
                TextColumn::make('branch.code')
                    ->label('Branch')
                    ->badge()
                    ->color('info')
                    ->placeholder('—'),
                TextColumn::make('order_date')
                    ->date('Y-m-d')
                    ->sortable(),
                TextColumn::make('total')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('source')
                    ->badge()
                    ->color(fn ($state) => $state === 'WMS' ? 'info' : 'gray'),
                TextColumn::make('status')
                    ->badge(),
            ])
            ->filters([
                SelectFilter::make('status')->options(SalesOrderStatus::class),
                SelectFilter::make('source')->options(['ERP' => 'ERP', 'WMS' => 'WMS']),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
