<?php

namespace App\Filament\Erp\Resources\Branches\Schemas;

use App\Enums\BranchStatus;
use App\Filament\Components\MoneyInput;
use App\Filament\Components\StatusSelect;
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
                MoneyInput::make('credit_limit')->label('Credit Limit'),
                MoneyInput::make('outstanding_balance')
                    ->label('Outstanding Balance')
                    ->default(0),
                StatusSelect::make(BranchStatus::class, BranchStatus::GoodStanding),
            ]);
    }
}
