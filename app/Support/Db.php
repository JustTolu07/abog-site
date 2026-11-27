<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class Db
{
    /** Case-insensitive LIKE operator for the active driver (PostgreSQL's LIKE is case-sensitive). */
    public static function like(): string
    {
        return DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
    }

    /** Escape LIKE wildcards in user input. */
    public static function escapeLike(string $value): string
    {
        return addcslashes($value, '%_\\');
    }
}
