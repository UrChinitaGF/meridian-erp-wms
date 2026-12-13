<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;
use App\Models\Vendor;

// [CRITICAL] RBAC by policy, never only by hiding UI elements (invariant §6.5).
// Same matrix as purchasing: Admin full; Sales Manager view-only.
class VendorPolicy
{
    public function viewAny(User $user): bool { return in_array($user->role, [UserRole::Admin, UserRole::SalesManager]); }

    public function view(User $user, Vendor $vendor): bool { return in_array($user->role, [UserRole::Admin, UserRole::SalesManager]); }

    public function create(User $user): bool { return $user->role === UserRole::Admin; }

    public function update(User $user, Vendor $vendor): bool { return $user->role === UserRole::Admin; }

    public function delete(User $user, Vendor $vendor): bool { return $user->role === UserRole::Admin; }

    public function deleteAny(User $user): bool { return $user->role === UserRole::Admin; }
}
