<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\BranchOrder;
use App\Models\User;

// [CRITICAL] RBAC by policy, never only by hiding UI elements (invariant §6.5).
// WMS reconciliation queue: Admin full control; Branch User sees own branch
// only (query scoped in the resource) and never edits/creates records here —
// branch orders are born exclusively through OrderingService (PlaceOrder page).
class BranchOrderPolicy
{
    public function viewAny(User $user): bool { return in_array($user->role, [UserRole::Admin, UserRole::BranchUser]); }

    public function view(User $user, BranchOrder $branchOrder): bool
    {
        if ($user->role === UserRole::Admin) { return true; }

        // [CRITICAL] Branch users are scoped to their own branch's orders.
        return $user->role === UserRole::BranchUser && $user->branch_id === $branchOrder->branch_id;
    }

    public function create(User $user): bool { return false; }

    public function update(User $user, BranchOrder $branchOrder): bool { return $user->role === UserRole::Admin; }

    public function delete(User $user, BranchOrder $branchOrder): bool { return $user->role === UserRole::Admin; }

    public function deleteAny(User $user): bool { return $user->role === UserRole::Admin; }
}
