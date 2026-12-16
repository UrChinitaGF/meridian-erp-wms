<?php

namespace App\Filament\Erp\Resources\PurchaseOrders\Tables;

use App\Enums\PurchaseOrderStatus;
use App\Enums\Severity;
use App\Services\AuditLogger;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('po_number')
                    ->label('PO #')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vendor.name')
                    ->searchable()
                    ->sortable()
                    ->placeholder('—'),
                TextColumn::make('items'),
                TextColumn::make('total')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge(),
            ])
            ->filters([
                SelectFilter::make('status')->options(PurchaseOrderStatus::class),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Model $record) => $record->status === PurchaseOrderStatus::Pending && auth()->user()->can('update', $record))
                    ->requiresConfirmation()
                    ->action(function (Model $record) {
                        abort_unless(auth()->user()->can('update', $record), 403);

                        $record->update(['status' => PurchaseOrderStatus::Approved]);
                        app(AuditLogger::class)->logUser(
                            auth()->user(),
                            "Approved purchase order {$record->po_number} ({$record->items})",
                            Severity::Low,
                            $record,
                        );
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
