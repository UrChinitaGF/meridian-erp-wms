<?php

namespace App\Filament\Erp\Resources\ActivityLogs\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
                TextColumn::make('actor')->searchable(),
                TextColumn::make('role')->badge()->color('gray'),
                TextColumn::make('event')->wrap(),
                TextColumn::make('severity')->badge(),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
