<?php

require_once __DIR__ . '/BaseController.php';

/**
 * HealthController — health check endpoint cho Render.com & kiểm tra kết nối Supabase.
 *
 * Routes:
 *   GET /api/health  → check()
 */
class HealthController extends BaseController
{
    public function check(): never
    {
        $this->requireMethod('GET');

        $supabaseUrl  = rtrim((string) env('SUPABASE_URL', ''), '/');
        $supabaseAnon = (string) env('SUPABASE_ANON_KEY', '');
        $dbUrl        = env('DATABASE_URL') ?: env('SUPABASE_DB_URL');
        $dbHost       = (string) env('DB_HOST', '');

        $status = [
            'status'    => 'ok',
            'service'   => 'angel-choir-api',
            'timestamp' => (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d\TH:i:s\Z'),
            'php'       => PHP_VERSION,
            'supabase'  => [
                'auth_configured' => ($supabaseUrl !== '' && $supabaseAnon !== ''),
                'project_host'    => $supabaseUrl ? (parse_url($supabaseUrl, PHP_URL_HOST) ?: null) : null,
                'db_mode'         => $dbUrl ? 'database_url' : ('host:' . ($dbHost ?: 'unset')),
            ],
        ];

        // Kiểm tra kết nối DB (Supabase PostgreSQL hoặc local PostgreSQL)
        try {
            Database::getInstance()->getConnection()->query('SELECT 1');
            $status['database'] = 'connected';
        } catch (\Throwable $e) {
            $status['status']   = 'degraded';
            $status['database'] = 'unreachable';
            if (env('APP_DEBUG', false)) {
                $status['database_error'] = $e->getMessage();
            }
        }

        $httpStatus = $status['status'] === 'ok' ? 200 : 503;
        $this->json($status, $httpStatus);
    }
}
