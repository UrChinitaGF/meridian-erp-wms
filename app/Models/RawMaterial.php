<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawMaterial extends Model
{
    protected $fillable = ['name', 'unit', 'conversion_ratio', 'price_per_unit', 'status'];

    protected function casts(): array
    {
        return [
            'conversion_ratio' => 'decimal:2',
            'price_per_unit' => 'decimal:2',
            'status' => 'boolean',
        ];
    }

    public function scopeMangoPuree($query)
    {
        return $query->where('name', 'Mango Puree');
    }

    public function scopePearl($query)
    {
        return $query->where('name', 'Pearl');
    }

    public function scopeNata($query)
    {
        return $query->where('name', 'Nata');
    }

    public function scopeGrahamCrumbs($query)
    {
        return $query->where('name', 'Graham Crumbs');
    }

    public function scopeOreoCrumbs($query)
    {
        return $query->where('name', 'Oreo Crumbs');
    }

    public function scopeChocolateChips($query)
    {
        return $query->where('name', 'Chocolate Chips');
    }

    public function scopeCheesecake($query)
    {
        return $query->where('name', 'Cheesecake');
    }

    public function scopeFrostedCreamCheese($query)
    {
        return $query->where('name', 'Frosted Cream Cheese');
    }
}