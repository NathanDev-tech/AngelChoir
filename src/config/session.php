<?php

/**
 * session.php — Khởi tạo session cho Angel Choir
 * Pattern giống RakiBookery: lifetime, save path, cookie params, CloudFront-safe headers.
 */

$lifetime = 7200; // 2 giờ

ini_set('session.gc_maxlifetime', $lifetime);
ini_set('session.gc_probability', 1);
ini_set('session.gc_divisor', 100);
ini_set('session.lazy_write', 1);

$sessionSavePath = '/tmp/php_sessions';
if (!is_dir($sessionSavePath)) {
    mkdir($sessionSavePath, 0700, true);
}
ini_set('session.save_path', $sessionSavePath);

// Đổi tên cookie tránh proxy/CDN tự strip PHPSESSID
ini_set('session.name', 'choir_sid');

// Detect HTTPS qua X-Forwarded-Proto (Render / reverse proxy)
$isHttps = env('APP_HTTPS', false)
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

session_set_cookie_params([
    'lifetime' => $lifetime,
    'path'     => '/',
    'domain'   => '',
    'secure'   => $isHttps,
    'samesite' => $isHttps ? 'None' : 'Lax',
    'httponly' => true,
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Báo proxy không cache response có session
if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Vary: Cookie');
}

// Session timeout theo last_activity
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $lifetime) {
    session_unset();
    session_destroy();
    session_start();
}
$_SESSION['last_activity'] = time();
