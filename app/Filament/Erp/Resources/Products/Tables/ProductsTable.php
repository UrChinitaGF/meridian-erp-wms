<?php

namespace App\Filament\Erp\Resources\Products\Tables;

use App\Exceptions\InsufficientStockException;
use App\Services\InventoryService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category')
                    ->badge()
                    ->color('gray')
                    ->searchable(),
                TextColumn::make('price')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('stock')
                    ->numeric()
                    ->sortable()
                    ->color(fn ($state) => ((int) $state) === 0 ? 'danger' : null),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => $state === 'Active' ? 'success' : 'gray'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                // Warehouse Staff "Stock In/Out" (prototype RBAC) — enforced
                // server-side against the policy AND the InventoryService guard.
                Action::make('adjustStock')
                    ->label('Stock In/Out')
                    ->icon('heroicon-o-arrows-right-left')
                    ->schema([
                        Radio::make('direction')
                            ->options(['in' => 'Stock In', 'out' => 'Stock Out'])
                            ->default('in')
                            ->inline(),
                        TextInput::make('qty')
                            ->numeric()
                            ->minValue(1)
                            ->required(),
                    ])
                    ->action(function (array $data, Model $record) {
                        // [CRITICAL] Policy check server-side — hiding the button
                        // alone is never the RBAC guarantee (invariant §6.5).
                        abort_unless(auth()->user()->can('update', $record), 403);

                        try {
                            DB::transaction(function () use ($data, $record) {
                                if ($data['direction'] === 'out') {
                                    app(InventoryService::class)->deductStock($record->id, (int) $data['qty']);
                                } else {
                                    app(InventoryService::class)->addStock($record->id, (int) $data['qty']);
                                }
                            });
                        } catch (InsufficientStockException $e) {
                            Notification::make()->title('Stock out failed')->body($e->getMessage())->danger()->send();

                            return;
                        }

                        Notification::make()->title('Stock updated')->success()->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
