<?php

$origins = array_filter(array_map('trim', explode(',', (string) env(
    'FRONTEND_URLS',
    'http://localhost:3000,http://127.0.0.1:3000,http://localhost:5173,http://127.0.0.1:5173'
))));

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie', 'secure-image/*', 'root'],
    'allowed_methods' => ['*'],
    'allowed_origins' => $origins,
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => ['Authorization'],
    'max_age' => 3600,
    'supports_credentials' => true,
];
