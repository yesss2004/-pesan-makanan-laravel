<?php

// Vercel serverless has a read-only filesystem except /tmp.
// Use a writable SQLite database in /tmp so Laravel can read/write it.
$sqliteSource = __DIR__ . '/../database/database.sqlite';
$sqliteTarget = '/tmp/database.sqlite';
$freshDatabase = false;

if (!file_exists($sqliteTarget)) {
    if (file_exists($sqliteSource)) {
        @copy($sqliteSource, $sqliteTarget);
    } else {
        @touch($sqliteTarget);
        $freshDatabase = true;
    }
}

$_ENV['DB_CONNECTION'] = 'sqlite';
$_ENV['DB_DATABASE'] = $sqliteTarget;
$_SERVER['DB_CONNECTION'] = 'sqlite';
$_SERVER['DB_DATABASE'] = $sqliteTarget;
putenv('DB_CONNECTION=sqlite');
putenv('DB_DATABASE=' . $sqliteTarget);

define('LARAVEL_START', microtime(true));

require __DIR__ . '/../vendor/autoload.php';

/** @var Illuminate\Foundation\Application $app */
$app = require __DIR__ . '/../bootstrap/app.php';

// Kalau database baru dibuat kosong di /tmp (misalnya database/database.sqlite
// tidak ikut di repo), jalankan migrasi dan seeder supaya aplikasi siap dipakai.
if ($freshDatabase) {
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    Illuminate\Support\Facades\Artisan::call('migrate', [
        '--seed' => true,
        '--force' => true,
    ]);
}

$app->handleRequest(Illuminate\Http\Request::capture());
