<?php

namespace App\Models;

use App\Enums\BranchStatus;
use App\Models\Concerns\LocksForUpdate;
use App\Notifications\WmsEventNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    use LocksForUpdate;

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

    // [CRITICAL] WMS events (payment verified/rejected) reach every user of
    // the branch via database notifications (prototype notifications parity).
    public function notifyBranchUsers(string $category, string $message): void
    {
        foreach ($this->users as $branchUser) {
            $branchUser->notify(new WmsEventNotification($category, $message));
        }
    }
}
