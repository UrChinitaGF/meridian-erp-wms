<?php

namespace App\Models;

use App\Enums\SalesOrderStatus;
use App\Support\Sequence;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesOrder extends Model
{
    protected $fillable = ['order_number', 'customer', 'order_date', 'total', 'status', 'source', 'branch_id'];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'total' => 'decimal:2',
            'status' => SalesOrderStatus::class,
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    // Sequence contract for sales orders ("SO-8001", prototype parity).
    public static function nextNumber(): string
    {
        return Sequence::next('SO', 'sales_orders', 'order_number', 8000);
    }
}
