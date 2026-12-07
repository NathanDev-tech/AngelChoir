<?php

// 1. Load biến môi trường
require_once "../config/env.php";
define('BASE_PATH', dirname(__DIR__, 2));
loadEnv(BASE_PATH . '/.env');

// 2. Composer autoload (Firebase JWT, v.v.)
require_once BASE_PATH . '/vendor/autoload.php';

// 3. Error reporting
$appEnv = env('APP_ENV', 'production');
error_reporting(E_ALL);
ini_set('display_errors', ($appEnv === 'dev' || env('APP_DEBUG', false)) ? 1 : 0);
ini_set('log_errors', 1);

// 4. Global error/exception handler
require_once "../config/error_handler.php";

// 5. Session
require_once "../config/session.php";

// 6. Database
require_once "../config/database.php";

// 7. JWT helpers
require_once "../config/jwt.php";

// 8. CORS
require_once "../config/cors.php";
handleCors();

// 9. Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

// 10. Routing
require_once "../routes/routes.php";
