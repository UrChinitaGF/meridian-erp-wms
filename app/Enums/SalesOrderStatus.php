<?php

namespace App\Enums;

enum SalesOrderStatus: string
{
    case Pending = 'Pending';
    case Processing = 'Processing';
    case Completed = 'Completed';

    // Status pill colors from the prototype design system:
    // amber = pending, info = in-flight, emerald = completed
    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Processing => 'info',
            self::Completed => 'success',
        };
    }
}
