<?php

namespace App\Policies;

use App\Models\ActivityLog;
use App\Models\User;

// [CRITICAL] RBAC by policy, never only by hiding UI elements (invariant §6.5).
// Audit trail is read-only and visible to all ERP personas (prototype parity);
// rows are only ever written by AuditLogger.
class ActivityLogPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, ActivityLog $activityLog): bool
    {
        return $user->isAdmin() || $activityLog->role === $user->role->value;
    }

    public function create(User $user): bool { return false; }

    public function update(User $user, ActivityLog $activityLog): bool { return false; }

    public function delete(User $user, ActivityLog $activityLog): bool { return false; }

    public function deleteAny(User $user): bool { return false; }
}
