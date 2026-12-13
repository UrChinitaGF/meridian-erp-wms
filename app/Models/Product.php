<?php

namespace App\Models;

use App\Enums\ProductStatus;
use App\Models\Concerns\LocksForUpdate;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use LocksForUpdate;

    protected $fillable = ['sku', 'name', 'category', 'price', 'stock', 'status'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'status' => ProductStatus::class,
        ];
    }

    // [CRITICAL] Live stock is authoritative ERP state. The WMS reads it at
    // request time (never cached) and guards order placement against it.
    public function hasStock(int $qty): bool
    {
        return $this->stock >= $qty;
    }
}
