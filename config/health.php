<?php

return [
    'checks' => [
        ItmoSoft\Health\Checks\ApplicationCheck::class,
        ItmoSoft\Health\Checks\PhpCheck::class,
        ItmoSoft\Health\Checks\DatabaseCheck::class,
        ItmoSoft\Health\Checks\CacheCheck::class,
        ItmoSoft\Health\Checks\StorageCheck::class,
        ItmoSoft\Health\Checks\MigrationsCheck::class,
    ],

    'storage' => [
        'disk' => env('HEALTH_STORAGE_DISK'),
        'probe' => true,
    ],

    'cache' => [
        'probe' => true,
    ],

    'database' => [
        'probe' => true,
        'check_migrations' => true,
    ],

    'history' => [
        'enabled' => false,
    ],
];
