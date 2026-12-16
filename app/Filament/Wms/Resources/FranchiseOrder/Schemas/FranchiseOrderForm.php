<?php

namespace App\Filament\Wms\Resources\FranchiseOrder\Schemas;

use App\Models\Branch;
use App\Models\Cup;
use App\Models\RawMaterial;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

// Field list for the franchise order create/edit forms, mirroring the
// fields on the FranchiseOrderPage (cup_id, qty, raw_material_id) plus
// the WMS-side payment fields. Order numbers and status are set
// server side in mutateFormDataBeforeCreate.
class FranchiseOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('branch_id')
                    ->label('Branch')
                    ->options(fn () => Branch::query()->orderBy('code')->get()->mapWithKeys(
                        fn (Branch $b) => [$b->id => "{$b->code} — {$b->name}"],
                    ))
                    ->disabled(fn () => auth()->user()?->isFranchise() ?? false)
                    ->dehydrated(fn () => !(auth()->user()?->isFranchise() ?? false))
                    ->required(),
                Select::make('cup_id')
                    ->label('Cup Variant')
                    ->options(fn () => Cup::where('status', true)
                        ->orderBy('size')
                        ->orderBy('color')
                        ->get()->mapWithKeys(
                            fn (Cup $c) => [$c->id => "{$c->size} - {$c->color} (" . number_format((float) $c->price, 2) . ")"]
                        ))
                    ->searchable()
                    ->required(),
                TextInput::make('qty')
                    ->label('Cup Count')
                    ->numeric()
                    ->minValue(1)
                    ->required(),
                Select::make('raw_material_id')
                    ->label('Raw Material')
                    ->options(fn () => RawMaterial::where('status', true)
                        ->orderBy('name')
                        ->get()->mapWithKeys(
                            fn (RawMaterial $rm) => [$rm->id => "{$rm->name} ({$rm->unit}) - ratio: {$rm->conversion_ratio}"]
                        ))
                    ->searchable()
                    ->required(),
                Select::make('payment_method')
                    ->label('Payment Method')
                    ->options(['Cash' => 'Cash', 'Bank' => 'Bank'])
                    ->default('Cash')
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'Pending' => 'Pending',
                        'Approved' => 'Approved',
                        'Delivered' => 'Delivered',
                        'Archived' => 'Archived',
                    ])
                    ->visible(fn () => auth()->user()?->isAdmin() ?? false),
            ]);
    }
}
