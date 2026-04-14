<?php

use Webman\Route;
use Webman\ApiDocs\Controller\ApiDocsController;

// Get configuration
$config = config('plugin.webman.api-docs.app', []);
$prefix = $config['route']['prefix'] ?? '/api-docs';
$middleware = $config['route']['middleware'] ?? [];

// Apply authentication middleware if enabled
if ($config['auth']['enabled'] ?? false) {
    $middleware[] = \Webman\ApiDocs\Middleware\AuthMiddleware::class;
}

// Register routes
Route::group($prefix, function () use ($prefix) {
    // Main documentation page
    Route::get('/', [ApiDocsController::class, 'index']);

    // JSON documentation
    Route::get('/json', [ApiDocsController::class, 'json']);

    // Export documentation
    Route::get('/export', [ApiDocsController::class, 'export']);

    // Also support without trailing slash
    Route::get('', [ApiDocsController::class, 'index']);
})->middleware($middleware);
