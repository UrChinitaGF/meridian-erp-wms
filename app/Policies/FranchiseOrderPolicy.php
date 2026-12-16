<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\FranchiseOrder;
use App\Models\User;

class FranchiseOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [UserRole::Admin, UserRole::BranchUser, UserRole::Franchise]);
    }

    public function view(User $user, FranchiseOrder $franchiseOrder): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        return in_array($user->role, [UserRole::BranchUser, UserRole::Franchise])
            && $user->branch_id === $franchiseOrder->branch_id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [UserRole::Admin, UserRole::Franchise]);
    }

    public function update(User $user, FranchiseOrder $franchiseOrder): bool
    {
        return $user->role === UserRole::Admin;
    }

    public function delete(User $user, FranchiseOrder $franchiseOrder): bool
    {
        return $user->role === UserRole::Admin;
    }

    public function deleteAny(User $user): bool
    {
        return $user->role === UserRole::Admin;
    }
}
