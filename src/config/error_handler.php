<?php

/**
 * Global Error & Exception Handler cho Angel Choir API
 *
 * Bắt các lỗi PHP chưa được xử lý (fatal errors, uncaught exceptions, E_ERROR),
 * ghi log nội bộ và trả JSON response thân thiện cho client.
 *
 * Cách hoạt động:
 *   1. set_exception_handler → bắt mọi Throwable chưa được catch
 *   2. set_error_handler     → bắt E_ERROR, E_WARNING, E_PARSE, ...
 *   3. register_shutdown_function → bắt fatal error (parse error, OOM, ...)
 *      vì fatal error không đi qua set_error_handler
 *
 * Biến môi trường:
 *   APP_DEBUG — true → trả chi tiết lỗi trong JSON (chỉ dùng khi dev)
 */

// ─────────────────────────────────────────────────────────────
// 1. Uncaught Exception / Error handler
// ─────────────────────────────────────────────────────────────
set_exception_handler(function (Throwable $e): void {
    $msg = sprintf(
        '[EXCEPTION] %s: %s in %s on line %d',
        get_class($e),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine()
    );
    error_log($msg);
    error_log('[EXCEPTION] Stack trace: ' . _truncateTrace($e->getTraceAsString()));

    _renderErrorResponse(500, 'Lỗi máy chủ nội bộ.', $e);
});

// ─────────────────────────────────────────────────────────────
// 2. PHP Error handler (E_WARNING, E_NOTICE, E_USER_ERROR, ...)
// ─────────────────────────────────────────────────────────────
set_error_handler(function (int $errno, string $errstr, string $errfile, int $errline): bool {
    if (!(error_reporting() & $errno)) {
        return false;
    }

    error_log(sprintf(
        '[%s] %s in %s on line %d',
        _errorLevelName($errno),
        $errstr,
        $errfile,
        $errline
    ));

    return false;
});

// ─────────────────────────────────────────────────────────────
// 3. Shutdown handler — bắt fatal errors
// ─────────────────────────────────────────────────────────────
register_shutdown_function(function (): void {
    $error = error_get_last();
    if (!$error) {
        return;
    }

    $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR];
    if (!in_array($error['type'], $fatalTypes, true)) {
        return;
    }

    error_log(sprintf(
        '[PHP Fatal] %s: %s in %s on line %d',
        _errorLevelName($error['type']),
        $error['message'],
        $error['file'],
        $error['line']
    ));

    _renderErrorResponse(500, 'Lỗi máy chủ nghiêm trọng.');
});

// ─────────────────────────────────────────────────────────────
// Helper: render JSON (cho /api/*) hoặc HTML (cho trang web)
// ─────────────────────────────────────────────────────────────
function _renderErrorResponse(int $code, string $userMessage, ?Throwable $e = null): void
{
    if (headers_sent()) {
        exit;
    }

    $uri      = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $accept   = $_SERVER['HTTP_ACCEPT'] ?? '';
    $wantsJson = str_starts_with($uri, '/api/') || str_contains($accept, 'application/json');

    http_response_code($code);
    header('Cache-Control: no-store');

    if ($wantsJson) {
        header('Content-Type: application/json; charset=utf-8');
        $body = ['success' => false, 'message' => $userMessage];

        if ($e && function_exists('env') && env('APP_DEBUG', false)) {
            $body['debug'] = [
                'exception' => get_class($e),
                'message'   => $e->getMessage(),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
                'trace'     => explode("\n", _truncateTrace($e->getTraceAsString())),
            ];
        }

        echo json_encode($body, JSON_UNESCAPED_UNICODE);
        exit;
    }

    header('Content-Type: text/html; charset=utf-8');
    $isDebug   = $e && function_exists('env') && env('APP_DEBUG', false);
    $debugHtml = $isDebug
        ? '<pre style="margin-top:1rem;padding:1rem;background:#0F172A;color:#F8FAFC;border-radius:10px;font-size:.78rem;overflow:auto;text-align:left">'
          . htmlspecialchars($e->getMessage() . "\n" . $e->getFile() . ':' . $e->getLine())
          . '</pre>'
        : '';

    echo '<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
       . '<title>Sự cố kết nối — Ca Đoàn Thiên Thần</title>'
       . '<link rel="stylesheet" href="/assets/design-system.css"></head>'
       . '<body style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem;background:#FAF9F6">'
       . '<div style="max-width:520px;width:100%;background:#fff;border:1px solid #E8E3D7;border-radius:22px;padding:2.25rem;text-align:center;box-shadow:0 20px 40px -12px rgba(8,17,38,.12)">'
       . '<div style="width:56px;height:56px;border-radius:50%;background:#FFFBEB;border:1px solid #FDE68A;color:#C68B2C;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.5rem">✝</div>'
       . '<h1 style="font-family:Playfair Display,serif;font-size:1.5rem;color:#0F172A;margin-bottom:.5rem">' . htmlspecialchars($userMessage) . '</h1>'
       . '<p style="font-size:.9rem;color:#64748B;line-height:1.65;margin-bottom:1.25rem">Hệ thống hiện chưa kết nối được với máy chủ dữ liệu (Supabase/PostgreSQL). Vui lòng kiểm tra cấu hình kết nối và thử lại.</p>'
       . '<div style="display:flex;gap:.65rem;justify-content:center;flex-wrap:wrap">'
       . '<a href="/" class="btn btn-primary btn-sm">Thử lại trang chủ</a>'
       . '<a href="/api/health" class="btn btn-outline btn-sm">Kiểm tra /api/health</a>'
       . '</div>' . $debugHtml . '</div></body></html>';
    exit;
}

// ─────────────────────────────────────────────────────────────
// Helper: tên readable của error level
// ─────────────────────────────────────────────────────────────
function _errorLevelName(int $level): string
{
    $map = [
        E_ERROR             => 'E_ERROR',
        E_WARNING           => 'E_WARNING',
        E_PARSE             => 'E_PARSE',
        E_NOTICE            => 'E_NOTICE',
        E_CORE_ERROR        => 'E_CORE_ERROR',
        E_CORE_WARNING      => 'E_CORE_WARNING',
        E_COMPILE_ERROR     => 'E_COMPILE_ERROR',
        E_COMPILE_WARNING   => 'E_COMPILE_WARNING',
        E_USER_ERROR        => 'E_USER_ERROR',
        E_USER_WARNING      => 'E_USER_WARNING',
        E_USER_NOTICE       => 'E_USER_NOTICE',
        E_STRICT            => 'E_STRICT',
        E_RECOVERABLE_ERROR => 'E_RECOVERABLE_ERROR',
        E_DEPRECATED        => 'E_DEPRECATED',
        E_USER_DEPRECATED   => 'E_USER_DEPRECATED',
    ];
    return $map[$level] ?? "UNKNOWN({$level})";
}

// ─────────────────────────────────────────────────────────────
// Helper: cắt ngắn stack trace (tránh log quá dài)
// ─────────────────────────────────────────────────────────────
function _truncateTrace(string $trace, int $maxLines = 10): string
{
    $lines = explode("\n", $trace);
    if (count($lines) <= $maxLines) {
        return $trace;
    }
    $kept   = array_slice($lines, 0, $maxLines);
    $kept[] = '... (' . (count($lines) - $maxLines) . ' dòng bị cắt) ...';
    return implode("\n", $kept);
}
