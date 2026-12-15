<?php

namespace App\Models;

use App\Enums\Severity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    protected $fillable = ['actor', 'role', 'event', 'severity', 'subject_type', 'subject_id'];

    protected function casts(): array
    {
        return [
            'severity' => Severity::class,
        ];
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}
