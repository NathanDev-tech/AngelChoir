<?php

/**
 * PHPUnit bootstrap — chuẩn bị môi trường test.
 */

// Autoload Composer
require_once dirname(__DIR__) . '/vendor/autoload.php';

// Load env helpers
require_once dirname(__DIR__) . '/src/config/env.php';

// Nạp .env.test nếu có, fallback .env
$envFile = dirname(__DIR__) . '/.env.test';
if (!file_exists($envFile)) {
    $envFile = dirname(__DIR__) . '/.env';
}
loadEnv($envFile);

// Định nghĩa BASE_PATH cho các file cần
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}
