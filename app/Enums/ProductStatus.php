<?php

namespace App\Enums;

enum ProductStatus: string
{
    case Active = 'Active';
    case Inactive = 'Inactive';

    public function getColor(): string
    {
        return match ($this) {
            self::Active => 'success',
            self::Inactive => 'gray',
        };
    }
}
