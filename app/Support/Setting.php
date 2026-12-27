<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Setting
{
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("setting:{$key}", 3600, fn () =>
            DB::table('system_settings')->where('key', $key)->value('value') ?? $default
        );
    }

    public static function forget(string $key): void
    {
        Cache::forget("setting:{$key}");
    }
}
