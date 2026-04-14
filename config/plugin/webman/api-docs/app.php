<?php

return [
    'enable' => true,

    // API Documentation Configuration
    'title' => 'API Documentation',
    'description' => 'Auto-generated API documentation for Webman',
    'version' => '1.0.0',

    // Controller directories to scan
    'controllers' => [
        base_path() . '/app/controller',
    ],

    // API Servers (for OpenAPI export)
    'servers' => [
        [
            'url' => request()->host(),
            'description' => 'Production Server',
        ],
    ],

    // Authentication Configuration
    'auth' => [
        'enabled' => false,
        'type' => 'bearer', // bearer, api_key, basic
        'token' => env('API_DOCS_TOKEN', ''),
    ],

    // UI Configuration
    'ui' => [
        'theme' => 'light', // light, dark
        'show_try_it' => true,
        'show_export' => true,
    ],

    // Route Configuration
    'route' => [
        'prefix' => '/api-docs',
        'middleware' => [],
    ],

    // Cache Configuration
    'cache' => [
        'enabled' => false,
        'ttl' => 3600, // seconds
    ],

    // Exclude patterns
    'exclude' => [
        // Controllers or methods to exclude
        // 'App\Controller\Admin\*',
        // '*.internal',
    ],
];
