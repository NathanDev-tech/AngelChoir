<?php

/**
 * Database — kết nối PostgreSQL qua PDO.
 *
 * Hỗ trợ 2 chế độ (ưu tiên DATABASE_URL):
 *   1. DATABASE_URL=postgresql://user:pass@host:port/dbname?sslmode=require
 *   2. DB_HOST / DB_PORT / DB_NAME / DB_USERNAME / DB_PASSWORD / DB_SSLMODE
 *
 * Singleton — tái sử dụng kết nối trong cùng một request.
 */
class Database
{
    private \PDO $conn;
    private static ?self $instance = null;

    private function __construct()
    {
        [$dsn, $user, $pass, $isPooler] = $this->parseDsn();

        try {
            $this->conn = new \PDO($dsn, $user, $pass, [
                \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                // Transaction pooler (PgBouncer port 6543) không hỗ trợ server-side prepared statements
                \PDO::ATTR_EMULATE_PREPARES   => $isPooler,
                \PDO::ATTR_TIMEOUT            => 5,
            ]);
        } catch (\PDOException $e) {
            error_log('[AngelChoir] DB connection error: ' . $e->getMessage());
            throw $e;
        }
    }

    /** Trả về [dsn, user, password, isTransactionPooler]. */
    private function parseDsn(): array
    {
        $url = env('DATABASE_URL') ?: env('SUPABASE_DB_URL');

        if ($url) {
            $p    = parse_url($url);
            $host = $p['host'] ?? 'localhost';
            $port = (int) ($p['port'] ?? 5432);
            $db   = ltrim($p['path'] ?? '/postgres', '/');
            $user = isset($p['user']) ? urldecode($p['user']) : null;
            $pass = isset($p['pass']) ? urldecode($p['pass']) : null;

            // Giữ các tham số query (sslmode, options…) nếu có
            $extra = '';
            if (!empty($p['query'])) {
                // Chuyển query string → PDO params
                parse_str($p['query'], $params);
                foreach ($params as $k => $v) {
                    $extra .= ";{$k}={$v}";
                }
            } else {
                $extra = ';sslmode=require';
            }

            $dsn = "pgsql:host={$host};port={$port};dbname={$db}{$extra}";
            return [$dsn, $user, $pass, $port === 6543];
        }

        // Chế độ tường minh
        $host = env('DB_HOST', 'localhost');
        $port = (int) env('DB_PORT', '5432');
        $db   = env('DB_NAME', 'postgres');
        $ssl  = env('DB_SSLMODE', 'require');
        $user = env('DB_USERNAME', 'postgres');
        $pass = env('DB_PASSWORD', '');

        $dsn  = "pgsql:host={$host};port={$port};dbname={$db};sslmode={$ssl}";
        return [$dsn, $user, $pass, $port === 6543];
    }

    public function getConnection(): \PDO
    {
        return $this->conn;
    }

    public static function getInstance(): static
    {
        if (self::$instance === null) {
            self::$instance = new static();
        }
        return self::$instance;
    }

    /** Reset singleton — dùng trong tests hoặc khi reconnect. */
    public static function reset(): void
    {
        self::$instance = null;
    }
}
