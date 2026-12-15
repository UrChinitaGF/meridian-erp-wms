<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

// [CRITICAL] RBAC by policy, never only by hiding UI elements (invariant §6.5).
// User management (RBAC) is admin-only.
class UserPolicy
{
    public function viewAny(User $user): bool { return $user->role === UserRole::Admin; }

    public function view(User $user, User $model): bool { return $user->role === UserRole::Admin; }

    public function create(User $user): bool { return $user->role === UserRole::Admin; }

    public function update(User $user, User $model): bool { return $user->role === UserRole::Admin; }

    public function delete(User $user, User $model): bool { return $user->role === UserRole::Admin && $user->id !== $model->id; }

    public function deleteAny(User $user): bool { return $user->role === UserRole::Admin; }
}
