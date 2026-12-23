<?php

// Vercel serverless has a read-only filesystem except /tmp.
// Copy the bundled SQLite database to /tmp so Laravel can read/write it.
$sqliteSource = __DIR__ . '/../database/database.sqlite';
$sqliteTarget = '/tmp/database.sqlite';

if (file_exists($sqliteSource) && !file_exists($sqliteTarget)) {
    @copy($sqliteSource, $sqliteTarget);
}

if (file_exists($sqliteTarget)) {
    $_ENV['DB_CONNECTION'] = 'sqlite';
    $_ENV['DB_DATABASE'] = $sqliteTarget;
    $_SERVER['DB_CONNECTION'] = 'sqlite';
    $_SERVER['DB_DATABASE'] = $sqliteTarget;
    putenv('DB_CONNECTION=sqlite');
    putenv('DB_DATABASE=' . $sqliteTarget);
}

require __DIR__ . '/../public/index.php';
