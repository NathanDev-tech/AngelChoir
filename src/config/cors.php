<?php

/**
 * CORS — xử lý Cross-Origin Resource Sharing cho SPA React.
 *
 * CORS_ORIGINS (env): danh sách origin được phép, cách nhau bởi dấu phẩy.
 *   Dev:  http://localhost:5173,http://localhost:3000
 *   Prod: https://cadoan-thien-than.onrender.com
 *
 * Preflight (OPTIONS) được xử lý và thoát ngay tại đây.
 */
function handleCors(): void
{
    $allowedOrigins = array_filter(array_map(
        'trim',
        explode(',', (string) env('CORS_ORIGINS', 'http://localhost:5173'))
    ));

    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';

    if ($origin && in_array($origin, $allowedOrigins, true)) {
        header("Access-Control-Allow-Origin: {$origin}");
        header('Access-Control-Allow-Credentials: true');
        header('Vary: Origin');
    }

    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    header('Access-Control-Max-Age: 86400');

    // Preflight — trả 204 và dừng
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
}
