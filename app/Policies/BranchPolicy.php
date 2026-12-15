<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Branch;
use App\Models\User;

// [CRITICAL] RBAC by policy, never only by hiding UI elements (invariant §6.5).
// Branch / credit ledger: Admin full; Sales Manager view-only.
class BranchPolicy
{
    public function viewAny(User $user): bool { return in_array($user->role, [UserRole::Admin, UserRole::SalesManager]); }

    public function view(User $user, Branch $branch): bool { return in_array($user->role, [UserRole::Admin, UserRole::SalesManager]); }

    public function create(User $user): bool { return $user->role === UserRole::Admin; }

    public function update(User $user, Branch $branch): bool { return $user->role === UserRole::Admin; }

    public function delete(User $user, Branch $branch): bool { return $user->role === UserRole::Admin; }

    public function deleteAny(User $user): bool { return $user->role === UserRole::Admin; }
}
