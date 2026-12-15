<?php

namespace App\Filament\Erp\Resources\ActivityLogs;

use App\Filament\Erp\Resources\ActivityLogs\Pages\ListActivityLogs;
use App\Filament\Erp\Resources\ActivityLogs\Schemas\ActivityLogForm;
use App\Filament\Erp\Resources\ActivityLogs\Tables\ActivityLogsTable;
use App\Models\ActivityLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

// [MIGRATION-TARGET] prototype "audit" collection -> ActivityLog (AuditLogger)
// Read-only by policy: rows are only ever written by AuditLogger.
class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Administration';
    }

    public static function getNavigationLabel(): \Illuminate\Contracts\Support\Htmlable|string
    {
        return 'Audit Log';
    }

    public static function getNavigationIcon(): BackedEnum|\Illuminate\Contracts\Support\Htmlable|string|null
    {
        return Heroicon::OutlinedListBullet;
    }

    public static function getModelLabel(): string
    {
        return 'Audit Entry';
    }
    public static function form(Schema $schema): Schema
    {
        return ActivityLogForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ActivityLogsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivityLogs::route('/'),
        ];
    }
}
