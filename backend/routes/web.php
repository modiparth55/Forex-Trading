<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Forex Exchange API is running!',
        'status' => 'success',
        'timestamp' => now(),
        'database_status' => 'pending_configuration',
        'available_endpoints' => [
            'GET /' => 'This status page',
            'POST /api/register' => 'User registration',
            'POST /api/login' => 'User login',
            'GET /api/profile' => 'User profile (requires auth)',
            'GET /api/orders' => 'Order book',
            'POST /api/orders' => 'Place order (requires auth)',
        ]
    ]);
});

Route::get('/test', function () {
    return 'Laravel backend is working!';
});
