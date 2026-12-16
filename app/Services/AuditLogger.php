<?php

namespace App\Services;

use App\Enums\Severity;
use App\Models\ActivityLog;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class AuditLogger
{
    public function log(string $event, string $actor, string $role, Severity $severity = Severity::Low, ?Model $subject = null): ActivityLog
    {
        return ActivityLog::create([
            'actor' => $actor,
            'role' => $role,
            'event' => $event,
            'severity' => $severity,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
        ]);
    }

    public function logUser(User $user, string $event, Severity $severity = Severity::Low, ?Model $subject = null): ActivityLog
    {
        return $this->log($event, $user->name, $user->role->value, $severity, $subject);
    }

    // [CRITICAL] Every WMS write into ERP is audit-logged with the actor
    // label "Branch #xxx (WMS)" and severity Medium (invariant §6.4).
    public function logWmsWrite(Branch $branch, string $event, ?Model $subject = null): ActivityLog
    {
        return $this->log($event, $branch->wmsActor(), 'Branch User', Severity::Medium, $subject);
    }
}
