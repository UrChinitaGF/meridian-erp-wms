<?php

namespace App\Models;

use App\Enums\BranchStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    protected $fillable = ['code', 'name', 'credit_limit', 'outstanding_balance', 'status'];

    protected function casts(): array
    {
        return [
            'credit_limit' => 'decimal:2',
            'outstanding_balance' => 'decimal:2',
            'status' => BranchStatus::class,
        ];
    }

    public function branchOrders(): HasMany
    {
        return $this->hasMany(BranchOrder::class);
    }

    public function franchiseOrders(): HasMany
    {
        return $this->hasMany(FranchiseOrder::class);
    }

    public function cupStocks(): HasMany
    {
        return $this->hasMany(BranchCupStock::class);
    }

    public function rawMaterialStocks(): HasMany
    {
        return $this->hasMany(BranchRawMaterialStock::class);
    }

    public function salesOrders(): HasMany
    {
        return $this->hasMany(SalesOrder::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // [CRITICAL] Credit guard basis: an order may only push outstanding_balance
    // up to credit_limit. Both values are read live from the ERP database.
    public function remainingCredit(): float
    {
        return round((float) $this->credit_limit - (float) $this->outstanding_balance, 2);
    }

    public function branchNumber(): string
    {
        return substr($this->code, 3); // "BR-402" -> "402"
    }

    public function shortName(): string
    {
        return explode(' ', $this->name)[0]; // "BGC Flagship Store" -> "BGC"
    }

    // [CRITICAL] Audit actor label for every WMS write into ERP (master plan §6.4)
    public function wmsActor(): string
    {
        return "Branch #{$this->branchNumber()} (WMS)";
    }

    // Customer label used on sales orders auto-created during reconciliation
    public function erpCustomer(): string
    {
        return "Branch #{$this->branchNumber()} ({$this->shortName()})";
    }
}
