<?php

namespace App\Filament\Wms\Resources\FranchiseOrder\Pages;

use App\Filament\Wms\Resources\FranchiseOrderResource;
use App\Models\FranchiseOrder;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateFranchiseOrder extends CreateRecord
{
    protected static string $resource = FranchiseOrderResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->resource::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();

        $cup = \App\Models\Cup::query()->whereKey($data['cup_id'])->firstOrFail();
        $rawMaterial = \App\Models\RawMaterial::query()->whereKey($data['raw_material_id'])->firstOrFail();

        // Compute required raw material qty
        $neededQty = (int) ($data['qty'] * $rawMaterial->conversion_ratio);

        // Check branch raw material stock
        $branch = $user->isFranchise()
            ? $user->branch
            : \App\Models\Branch::query()->whereKey($data['branch_id'] ?? 1)->firstOrFail();

        $branchRawMaterialStock = $branch->rawMaterialStocks()
            ->where('raw_material_id', $rawMaterial->id)
            ->first();

        if (!$branchRawMaterialStock) {
            throw new \Exception("No raw material stock record for {$rawMaterial->name} at branch #{$branch->code}");
        }

        $availableQty = (int) $branchRawMaterialStock->stock_quantity;

        if ($availableQty < $neededQty) {
            throw new \Exception(
                "Insufficient stock for {$rawMaterial->name} ({$availableQty} available, {$neededQty} needed). " .
                "Contact admin to increase stock."
            );
        }

        // Generate order number
        $orderNumber = \App\Support\Sequence::next('FR', 'franchise_orders', 'order_number', 9000);

        // Strip page-only fields that have no column on franchise_orders.
        unset($data['cup_count'], $data['current_cup_stock'], $data['current_raw_material_stock'], $data['proof']);

        $data['order_number'] = $orderNumber;
        $data['branch_id'] = $branch->id;
        $data['status'] = 'Pending';
        $data['payment_method'] = $data['payment_method'] ?? 'Cash';

        // Write audit log
        app(\App\Services\AuditLogger::class)->logUser(
            $user,
            "Placed franchise order {$orderNumber}: {$data['qty']}x {$cup->size} - {$cup->color}, {$neededQty}x {$rawMaterial->name}",
            \App\Enums\Severity::Medium
        );

        return $data;
    }
}