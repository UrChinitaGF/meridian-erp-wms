<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cup extends Model
{
    protected $fillable = ['size', 'color', 'price', 'status'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'status' => 'boolean',
        ];
    }

    public function scopeTallGold($query)
    {
        return $query->where('size', 'TALL')->where('color', 'GOLD');
    }

    public function scopeTallRed($query)
    {
        return $query->where('size', 'TALL')->where('color', 'RED');
    }

    public function scopeGrandeGold($query)
    {
        return $query->where('size', 'GRANDE')->where('color', 'GOLD');
    }

    public function scopeGrandeRed($query)
    {
        return $query->where('size', 'GRANDE')->where('color', 'RED');
    }
}