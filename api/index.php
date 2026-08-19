<?php

/**
 * Serverless entry point for Vercel (vercel-php).
 */
$storage = '/tmp/storage';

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

if (! getenv('APP_URL') && getenv('VERCEL_URL')) {
    $url = 'https://'.getenv('VERCEL_URL');
    putenv('APP_URL='.$url);
    $_ENV['APP_URL'] = $url;
    $_SERVER['APP_URL'] = $url;
}

if (! getenv('APP_KEY')) {
    $material = getenv('VERCEL_PROJECT_ID') ?: 'hamiltech';
    $key = 'base64:'.base64_encode(hash('sha256', 'hamiltech-app-key-'.$material, true));
    putenv('APP_KEY='.$key);
    $_ENV['APP_KEY'] = $key;
    $_SERVER['APP_KEY'] = $key;
}

if (! getenv('DATABASE_URL') && getenv('POSTGRES_URL')) {
    putenv('DATABASE_URL='.getenv('POSTGRES_URL'));
    $_ENV['DATABASE_URL'] = getenv('POSTGRES_URL');
    $_SERVER['DATABASE_URL'] = getenv('POSTGRES_URL');
}

if (! getenv('DB_URL') && getenv('DATABASE_URL')) {
    putenv('DB_URL='.getenv('DATABASE_URL'));
    $_ENV['DB_URL'] = getenv('DATABASE_URL');
    $_SERVER['DB_URL'] = getenv('DATABASE_URL');
}

if (getenv('DATABASE_URL') || getenv('DB_URL')) {
    if (! getenv('DB_CONNECTION')) {
        putenv('DB_CONNECTION=pgsql');
        $_ENV['DB_CONNECTION'] = 'pgsql';
        $_SERVER['DB_CONNECTION'] = 'pgsql';
    }
    if (! getenv('DB_SSLMODE')) {
        putenv('DB_SSLMODE=require');
        $_ENV['DB_SSLMODE'] = 'require';
        $_SERVER['DB_SSLMODE'] = 'require';
    }
} elseif (! getenv('DB_CONNECTION')) {
    putenv('DB_CONNECTION=sqlite');
    putenv('DB_DATABASE=/tmp/database.sqlite');
    $_ENV['DB_CONNECTION'] = 'sqlite';
    $_ENV['DB_DATABASE'] = '/tmp/database.sqlite';
    $_SERVER['DB_CONNECTION'] = 'sqlite';
    $_SERVER['DB_DATABASE'] = '/tmp/database.sqlite';
}

require __DIR__.'/../public/index.php';
