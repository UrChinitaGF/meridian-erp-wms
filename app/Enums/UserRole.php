<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'Admin';
    case SalesManager = 'Sales Manager';
    case WarehouseStaff = 'Warehouse Staff';
    case BranchUser = 'Branch User';
    case Franchise = 'Franchise';

    public function getColor(): string
    {
        return match ($this) {
            self::Admin => 'danger',
            self::SalesManager => 'info',
            self::WarehouseStaff => 'warning',
            self::BranchUser => 'gray',
            self::Franchise => 'success',
        };
    }
}
