<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\SalesOrder;
use App\Models\User;

// [CRITICAL] RBAC by policy, never only by hiding UI elements (invariant §6.5).
// Admin + Sales Manager: full sales & orders; Warehouse Staff: none.
class SalesOrderPolicy
{
    public function viewAny(User $user): bool { return in_array($user->role, [UserRole::Admin, UserRole::SalesManager]); }

    public function view(User $user, SalesOrder $salesOrder): bool { return in_array($user->role, [UserRole::Admin, UserRole::SalesManager]); }

    public function create(User $user): bool { return in_array($user->role, [UserRole::Admin, UserRole::SalesManager]); }

    public function update(User $user, SalesOrder $salesOrder): bool { return in_array($user->role, [UserRole::Admin, UserRole::SalesManager]); }

    public function delete(User $user, SalesOrder $salesOrder): bool { return $user->role === UserRole::Admin; }

    public function deleteAny(User $user): bool { return $user->role === UserRole::Admin; }
}
