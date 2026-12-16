<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FranchiseOrder extends Model
{
    protected $fillable = [
        'order_number',
        'branch_id',
        'cup_id',
        'raw_material_id',
        'qty',
        'status',
        'payment_method',
        'payment_received_at',
        'delivered_by',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'status' => 'string',
            'payment_received_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    public function cup(): BelongsTo
    {
        return $this->belongsTo(Cup::class);
    }

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}