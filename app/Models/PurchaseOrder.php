<?php

namespace App\Models;

use App\Enums\PurchaseOrderStatus;
use App\Support\Sequence;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseOrder extends Model
{
    protected $fillable = ['po_number', 'vendor_id', 'items', 'total', 'status'];

    protected function casts(): array
    {
        return [
            'status' => PurchaseOrderStatus::class,
            'total' => 'decimal:2',
        ];
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    // Sequence contract for purchase orders ("PO-301", prototype parity).
    public static function nextNumber(): string
    {
        return Sequence::next('PO', 'purchase_orders', 'po_number', 300);
    }
}
