<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

// [CRITICAL] Server-side policy checks inside table/page action closures —
// hiding the button alone is never the RBAC guarantee (invariant §6.5).
class PolicyGuard
{
    public static function authorizeUpdate(Model $record): void
    {
        abort_unless(auth()->user()?->can('update', $record), 403);
    }
}
