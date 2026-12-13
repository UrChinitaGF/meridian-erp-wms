<?php

namespace App\Enums;

enum PurchaseOrderStatus: string
{
    case Pending = 'Pending';
    case Approved = 'Approved';

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Approved => 'success',
        };
    }
}
