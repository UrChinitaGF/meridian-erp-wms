<?php

namespace App\Enums;

enum Severity: string
{
    case Low = 'Low';
    case Medium = 'Medium';
    case High = 'High';

    public function getColor(): string
    {
        return match ($this) {
            self::Low => 'gray',
            self::Medium => 'warning',
            self::High => 'danger',
        };
    }
}
