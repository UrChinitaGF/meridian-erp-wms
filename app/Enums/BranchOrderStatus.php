<?php

namespace App\Enums;

enum BranchOrderStatus: string
{
    case PendingProof = 'Pending Proof';
    case UnderReview = 'Under Review';
    case Verified = 'Verified';
    case Rejected = 'Rejected';

    // WMS flow: Pending Proof -> Under Review -> Verified (prototype contract)
    public function getColor(): string
    {
        return match ($this) {
            self::PendingProof => 'warning',
            self::UnderReview => 'info',
            self::Verified => 'success',
            self::Rejected => 'danger',
        };
    }
}
