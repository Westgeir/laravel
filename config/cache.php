<?php

return [
    'default' => env('CACHE_STORE', 'file'),
    'stores' => [
        'file' => [
            'driver' => 'file',
            'path' => storage_path('framework/cache/data'),
        ],
        'database' => [
            'driver' => 'database',
            'connection' => env('DB_CONNECTION'),
            'table' => 'cache',
            'lock_connection' => env('DB_CONNECTION'),
            'lock_table' => 'cache_locks',
        ],
    ],
    'prefix' => env('CACHE_PREFIX', 'laravel_news_cache'),
];
