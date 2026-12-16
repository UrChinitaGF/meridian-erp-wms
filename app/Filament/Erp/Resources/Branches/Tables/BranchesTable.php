<?php

namespace App\Filament\Erp\Resources\Branches\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BranchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->searchable()->sortable(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('credit_limit')->label('Credit Limit')->money('USD')->sortable(),
                TextColumn::make('outstanding_balance')->label('Outstanding')->money('USD')->sortable(),
                TextColumn::make('remaining_credit')
                    ->label('Remaining Credit')
                    ->state(fn ($record) => number_format($record->remainingCredit(), 2))
                    ->prefix('$')
                    ->color(fn ($record) => $record->remainingCredit() <= 0 ? 'danger' : 'success'),
                TextColumn::make('status')->badge(),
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
