<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Product;
use App\Models\User;

// [CRITICAL] RBAC by policy, never only by hiding UI elements (invariant §6.5).
// Prototype RBAC matrix (applyRBAC): Admin full CRUD; Sales Manager view-only;
// Warehouse Staff update + stock in/out.
class ProductPolicy
{
    public function viewAny(User $user): bool { return true; }

    public function view(User $user, Product $product): bool { return true; }

    public function create(User $user): bool { return in_array($user->role, [UserRole::Admin, UserRole::WarehouseStaff]); }

    public function update(User $user, Product $product): bool { return in_array($user->role, [UserRole::Admin, UserRole::WarehouseStaff]); }

    public function delete(User $user, Product $product): bool { return $user->role === UserRole::Admin; }

    public function deleteAny(User $user): bool { return $user->role === UserRole::Admin; }
}
