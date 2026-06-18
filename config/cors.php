<?php

return [
    // Paths that should be handled by CORS.
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    // Allowed HTTP methods.
    'allowed_methods' => ['*'],

    // Allowed origins (your Ionic dev server).
    'allowed_origins' => [
        'http://localhost:8100',
        'http://127.0.0.1:8100',
        // You can add more origins if needed.
    ],

    // Patterns for allowed origins (optional).
    'allowed_origins_patterns' => [],

    // Allowed request headers.
    'allowed_headers' => ['*'],

    // Exposed headers (if any).
    'exposed_headers' => [],

    // Max age for preflight request cache.
    'max_age' => 0,

    // Whether to allow credentials (cookies, auth headers).
    'supports_credentials' => true,
];
