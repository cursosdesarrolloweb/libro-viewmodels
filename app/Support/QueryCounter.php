<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class QueryCounter
{
    public static function start(): void
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
    }

    public static function count(): int
    {
        return count(DB::getQueryLog());
    }
}
