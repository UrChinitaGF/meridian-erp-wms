<?php

namespace App\Filament\Wms\Resources\BranchOrders\Tables;

use App\Enums\BranchOrderStatus;
use App\Services\ReconciliationService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class BranchOrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->label('Order #')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('branch.code')
                    ->label('Branch')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('items'),
                TextColumn::make('qty')
                    ->numeric(),
                TextColumn::make('total')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('proof')
                    ->label('Proof')
                    ->placeholder('Pending Upload'),
                TextColumn::make('status')
                    ->badge(),
            ])
            ->filters([
                SelectFilter::make('status')->options(BranchOrderStatus::class),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('markUnderReview')
                    ->label('Mark Under Review')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->visible(fn (Model $record) => $record->status === BranchOrderStatus::PendingProof && auth()->user()->can('update', $record))
                    ->action(function (Model $record) {
                        abort_unless(auth()->user()->can('update', $record), 403);
                        $record->update(['status' => BranchOrderStatus::UnderReview]);
                    }),
                // [CRITICAL] Reconciliation entry point — runs the atomic
                // four-write transaction in ReconciliationService (invariant §6.3).
                Action::make('verifyPayment')
                    ->label('Verify Payment')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn (Model $record) => in_array($record->status, [BranchOrderStatus::PendingProof, BranchOrderStatus::UnderReview]) && auth()->user()->can('update', $record))
                    ->requiresConfirmation()
                    ->modalDescription('Deducts warehouse stock, creates a completed sales order, settles the branch credit, and writes the audit log — all in one transaction.')
                    ->action(function (Model $record) {
                        abort_unless(auth()->user()->can('update', $record), 403);

                        try {
                            $salesOrder = app(ReconciliationService::class)->verifyPayment($record, auth()->user());
                        } catch (RuntimeException $e) {
                            Notification::make()->title('Verification failed')->body($e->getMessage())->danger()->send();

                            return;
                        }

                        Notification::make()
                            ->title("Order {$record->order_number} verified")
                            ->body("Sales order {$salesOrder->order_number} created; credit settled.")
                            ->success()
                            ->send();
                    }),
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Model $record) => in_array($record->status, [BranchOrderStatus::PendingProof, BranchOrderStatus::UnderReview]) && auth()->user()->can('update', $record))
                    ->requiresConfirmation()
                    ->modalDescription('Releases the reserved branch credit and marks the order rejected.')
                    ->action(function (Model $record) {
                        abort_unless(auth()->user()->can('update', $record), 403);

                        app(ReconciliationService::class)->rejectPayment($record);

                        Notification::make()->title("Order {$record->order_number} rejected — credit released")->danger()->send();
                    }),
            ]);
    }
}
