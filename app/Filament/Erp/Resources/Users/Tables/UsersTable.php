<?php

namespace App\Filament\Erp\Resources\Users\Tables;

use App\Filament\Components\TableDefaults;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('role')->badge(),
                TextColumn::make('branch.code')->label('Branch')->placeholder('—'),
                TextColumn::make('status')->badge()->color(fn ($state) => $state === 'Active' ? 'success' : 'gray'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions(TableDefaults::bulkDeleteToolbar());
    }
}
