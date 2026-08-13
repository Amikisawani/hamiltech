<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    public static function value(string $key, mixed $default = null): mixed
    {
        $settings = static::remembered();

        return $settings[$key] ?? $default;
    }

    /**
     * @return array<string, string|null>
     */
    public static function remembered(): array
    {
        return Cache::remember('site_settings', 3600, function () {
            return static::query()->pluck('value', 'key')->all();
        });
    }

    public static function flushCache(): void
    {
        Cache::forget('site_settings');
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }
}
