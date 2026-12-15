<?php

namespace App\Models;

use App\Enums\BranchOrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BranchOrder extends Model
{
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
}
