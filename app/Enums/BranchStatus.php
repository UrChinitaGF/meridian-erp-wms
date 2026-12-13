<?php

namespace App\Enums;

enum BranchStatus: string
{
    case GoodStanding = 'Good Standing';
    case CreditLimitReached = 'Credit Limit Reached';

    public function getColor(): string
    {
        return match ($this) {
            self::GoodStanding => 'success',
            self::CreditLimitReached => 'danger',
        };
    }
}
