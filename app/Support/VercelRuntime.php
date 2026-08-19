<?php

namespace App\Support;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

class VercelRuntime
{
    public static function isVercel(): bool
    {
        return (bool) getenv('VERCEL');
    }

    public static function configure(Application $app): void
    {
        if (! self::isVercel()) {
            return;
        }

        $storage = '/tmp/storage';
        $app->useStoragePath($storage);

        foreach ([
            $storage.'/framework/cache/data',
            $storage.'/framework/sessions',
            $storage.'/framework/views',
            $storage.'/logs',
            $storage.'/app/public',
            $storage.'/app/private',
        ] as $directory) {
            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
        }
    }

    public static function ensureDatabase(): void
    {
        if (! self::isVercel()) {
            return;
        }

        $marker = '/tmp/hamiltech-db-ready';
        if (is_file($marker)) {
            return;
        }

        if (config('database.default') === 'sqlite') {
            $database = (string) config('database.connections.sqlite.database');
            $directory = dirname($database);
            if ($database !== ':memory:' && $directory !== '' && ! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            if ($database !== ':memory:' && ! is_file($database)) {
                touch($database);
            }
        }

        Artisan::call('migrate', ['--force' => true]);

        if (! Schema::hasTable('users') || \App\Models\User::query()->doesntExist()) {
            Artisan::call('db:seed', ['--force' => true]);
        }

        touch($marker);
    }
}
