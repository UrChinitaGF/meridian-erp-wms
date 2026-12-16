<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class Sequence
{
    // Human-readable sequential ids matching the prototype contract:
    // "SO-8001", "PO-301", "FF-9001", ... (max existing + 1; fallback start
    // reproduces the prototype's first number on an empty table).
    public static function next(string $prefix, string $table, string $column, int $fallbackStart = 1): string
    {
        $max = DB::table($table)->max($column);
        $digits = $max !== null ? (int) substr((string) $max, strlen($prefix) + 1) : $fallbackStart;

        return $prefix.'-'.($digits + 1);
    }
}
