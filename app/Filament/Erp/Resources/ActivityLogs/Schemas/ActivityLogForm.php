<?php

namespace App\Filament\Erp\Resources\ActivityLogs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

// Disabled inputs — the audit trail is immutable (view-only resource).
class ActivityLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('timestamp')->formatStateUsing(fn ($record) => $record?->created_at?->format('Y-m-d H:i'))->disabled(),
                TextInput::make('actor')->disabled(),
                TextInput::make('role')->disabled(),
                TextInput::make('event')->disabled(),
                TextInput::make('severity')->disabled(),
            ]);
    }
}
