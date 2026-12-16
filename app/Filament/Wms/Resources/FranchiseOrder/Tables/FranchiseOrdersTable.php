<?php

namespace App\Filament\Wms\Resources\FranchiseOrder\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FranchiseOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->label('Order #')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('branch.code')
                    ->label('Branch')
                    ->sortable(),
                TextColumn::make('cup.size')
                    ->label('Cup Size')
                    ->sortable(),
                TextColumn::make('cup.color')
                    ->label('Cup Color')
                    ->sortable(),
                TextColumn::make('qty')
                    ->label('Cup Count')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('rawMaterial.name')
                    ->label('Raw Material')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pending' => 'warning',
                        'Approved' => 'success',
                        'Delivered' => 'info',
                        'Archived' => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('payment_method')
                    ->label('Payment')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
                TextColumn::make('archived_at')
                    ->label('Archived At')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
