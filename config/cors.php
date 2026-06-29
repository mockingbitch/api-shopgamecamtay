<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Cho phép frontend Next.js (mặc định http://localhost:3000) gọi API.
    | Đặt nhiều origin bằng cách phân tách dấu phẩy trong biến FRONTEND_URL.
    | SSR (fetch phía server của Next) không bị ảnh hưởng bởi CORS.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => array_filter(
        array_map('trim', explode(',', (string) env('FRONTEND_URL', 'http://localhost:3000')))
    ),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Để true nếu sau này dùng Sanctum cookie auth cho SPA.
    'supports_credentials' => false,

];
