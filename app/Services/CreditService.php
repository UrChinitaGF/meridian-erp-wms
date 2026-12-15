<?php

namespace App\Services;

use App\Enums\BranchStatus;
use App\Exceptions\CreditLimitExceededException;
use App\Models\Branch;

class CreditService
{
    // [CRITICAL] Credit guard on a locked row (invariant §6.2):
    // outstanding_balance + order total must never exceed credit_limit.
    public function assertCanPlaceOrder(int $branchId, float $orderTotal): Branch
    {
        $branch = Branch::query()->whereKey($branchId)->lockForUpdate()->firstOrFail();

        if (round((float) $branch->outstanding_balance + $orderTotal, 2) > (float) $branch->credit_limit) {
            throw new CreditLimitExceededException(
                "Credit limit exceeded for {$branch->code} ({$branch->name}): outstanding {$branch->outstanding_balance} + {$orderTotal} > limit {$branch->credit_limit}."
            );
        }

        return $branch;
    }

    // Write-back #1 (prototype handleOrderSubmit): place order -> increment outstanding.
    public function increaseOutstanding(int $branchId, float $amount): Branch
    {
        $branch = Branch::query()->whereKey($branchId)->lockForUpdate()->firstOrFail();
        $branch->outstanding_balance = round((float) $branch->outstanding_balance + $amount, 2);

        if ($branch->outstanding_balance >= (float) $branch->credit_limit) {
            $branch->status = BranchStatus::CreditLimitReached;
        }

        $branch->save();

        return $branch;
    }

    // Write-back #2 (prototype verifyPayment): payment verified -> settle outstanding.
    public function settleOutstanding(int $branchId, float $amount): Branch
    {
        $branch = Branch::query()->whereKey($branchId)->lockForUpdate()->firstOrFail();
        $branch->outstanding_balance = max(0, round((float) $branch->outstanding_balance - $amount, 2));

        if ($branch->outstanding_balance < (float) $branch->credit_limit) {
            $branch->status = BranchStatus::GoodStanding;
        }

        $branch->save();

        return $branch;
    }
}
