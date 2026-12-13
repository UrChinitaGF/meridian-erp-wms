<?php

namespace App\Models;

use App\Enums\BranchOrderStatus;
use App\Models\Concerns\LocksForUpdate;
use App\Support\Sequence;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BranchOrder extends Model
{
    use LocksForUpdate;

    protected $fillable = [
        'order_number', 'branch_id', 'product_id', 'qty', 'items',
        'unit_price', 'total', 'proof', 'proof_path', 'status', 'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'unit_price' => 'decimal:2',
            'total' => 'decimal:2',
            'status' => BranchOrderStatus::class,
            'verified_at' => 'datetime',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Sequence contract for WMS branch orders ("FF-9001", prototype parity).
    public static function nextNumber(): string
    {
        return Sequence::next('FF', 'branch_orders', 'order_number', 9000);
    }
}
