<?php

namespace App\Filament\Erp\Resources\PurchaseOrders\Tables;

use App\Enums\PurchaseOrderStatus;
use App\Enums\Severity;
use App\Filament\Components\MoneyColumn;
use App\Filament\Components\TableDefaults;
use App\Services\AuditLogger;
use App\Support\PolicyGuard;
use Filament\Actions\Action;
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
                MoneyColumn::make('total'),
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
                    ->visible(fn (Model $record) => $record->status === PurchaseOrderStatus::Pending)
                    ->requiresConfirmation()
                    ->action(function (Model $record) {
                        PolicyGuard::authorizeUpdate($record);

                        $record->update(['status' => PurchaseOrderStatus::Approved]);
                        app(AuditLogger::class)->logUser(
                            auth()->user(),
                            "Approved purchase order {$record->po_number} ({$record->items})",
                            Severity::Low,
                            $record,
                        );
                    }),
            ])
            ->toolbarActions(TableDefaults::bulkDeleteToolbar());
    }
}
