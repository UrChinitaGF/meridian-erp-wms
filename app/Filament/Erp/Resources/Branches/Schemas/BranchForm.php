<?php

namespace App\Filament\Erp\Resources\Branches\Schemas;

use App\Enums\BranchStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BranchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->placeholder('BR-402'),
                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('credit_limit')
                    ->label('Credit Limit')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('$'),
                TextInput::make('outstanding_balance')
                    ->label('Outstanding Balance')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->prefix('$'),
                Select::make('status')
                    ->options(BranchStatus::class)
                    ->default(BranchStatus::GoodStanding)
                    ->required(),
            ]);
    }
}
