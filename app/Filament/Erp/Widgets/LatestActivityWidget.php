<?php

namespace App\Filament\Erp\Widgets;

use App\Models\ActivityLog;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

// [MIGRATION-TARGET] prototype dashboard activity table -> live table widget
// (prototype capped the list at 50 entries; here it is the latest 8)
class LatestActivityWidget extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(ActivityLog::query()->latest()->limit(8))
            ->columns([
                TextColumn::make('created_at')->label('Time')->dateTime('Y-m-d H:i'),
                TextColumn::make('actor'),
                TextColumn::make('role')->badge()->color('gray'),
                TextColumn::make('event')->wrap(),
                TextColumn::make('severity')->badge(),
            ])
            ->paginated(false);
    }
}
