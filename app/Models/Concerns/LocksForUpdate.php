<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

// [CRITICAL] Re-read a row under a pessimistic lock — never trust a possibly
// stale model instance that the WMS might be holding (invariants §6.1/§6.2).
// Must run inside the caller's DB::transaction (§6.3).
trait LocksForUpdate
{
    public function scopeLockAndFind(Builder $query, int|string $key): static
    {
        return $query->whereKey($key)->lockForUpdate()->firstOrFail();
    }
}
