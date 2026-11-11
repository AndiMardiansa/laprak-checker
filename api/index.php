<?php

declare(strict_types=1);

// On Vercel's read-only filesystem, redirect writable Laravel directories to /tmp/storage.
if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL')) {
    $storageDirectories = [
        '/tmp/storage/app/private/reports',
        '/tmp/storage/app/public',
        '/tmp/storage/framework/cache/data',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/framework/views',
        '/tmp/storage/logs',
    ];

    foreach ($storageDirectories as $directory) {
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
    }
}

require __DIR__.'/../public/index.php';
