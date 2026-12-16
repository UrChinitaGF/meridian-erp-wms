<?php

namespace App\Filament\Wms\Resources\FranchiseOrder\Pages;

use App\Filament\Wms\Resources\FranchiseOrderResource;
use App\Filament\Wms\Resources\FranchiseOrder\Schemas\FranchiseOrderForm;
use App\Filament\Wms\Resources\FranchiseOrder\Tables\FranchiseOrdersTable;
use App\Models\FranchiseOrder;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditFranchiseOrder extends EditRecord
{
    protected static string $resource = FranchiseOrderResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->resource::getUrl('index');
    }

    protected function mutateUpdateRecord(array $data): array
    {
        $franchiseOrder = FranchiseOrder::query()->whereKey($this->getRecord()?->id)->firstOrFail();
        $user = auth()->user();

        // When WMS approves the order
        if (isset($data['status']) && $data['status'] === 'Approved') {
            $franchiseOrder->status = 'Approved';
            $franchiseOrder->save();

            // Notify that order was approved
            Notification::make()
                ->title("Franchise order {$franchiseOrder->order_number} approved")
                ->body("Order approved by {$user->name}. Awaiting delivery confirmation.")
                ->success()
                ->send();

            // Write audit log
            app(\App\Services\AuditLogger::class)->logUser(
                $user,
                "Approved franchise order {$franchiseOrder->order_number}",
                \App\Enums\Severity::Medium,
                $franchiseOrder
            );
        }

        // When WMS marks as delivered
        if (isset($data['status']) && $data['status'] === 'Delivered') {
            $franchiseOrder->status = 'Delivered';
            $franchiseOrder->delivered_by = $user->id;
            $franchiseOrder->archived_at = now();
            $franchiseOrder->save();

            // Write audit log: delivery + payment received
            app(\App\Services\AuditLogger::class)->logUser(
                $user,
                "Delivered franchise order {$franchiseOrder->order_number}: payment received, order archived",
                \App\Enums\Severity::Medium,
                $franchiseOrder
            );

            // Notify franchise that order is complete
            Notification::make()
                ->title("Franchise order {$franchiseOrder->order_number} delivered")
                ->body("Order delivered and archived. Thank you for your franchise partnership.")
                ->success()
                ->send();
        }

        return $data;
    }
}