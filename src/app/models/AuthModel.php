<?php

require_once __DIR__ . '/BaseModel.php';

/**
 * AuthModel — xác thực qua Supabase Auth REST API, phân quyền qua DB.
 *
 * Luồng đăng nhập (session-based):
 *   1. Gọi POST https://<project>.supabase.co/auth/v1/token?grant_type=password
 *   2. Dùng user.id kiểm tra choir_private.admins → xác định role
 *   3. Lưu UserID / Name / Email / Role vào $_SESSION
 *
 * Luồng đăng nhập (JWT-based / /api/*):
 *   Giống bước 1-2 nhưng phát hành JWT nội bộ HS256 thay vì session.
 */
class AuthModel
{
    private ?\PDO $conn = null;
    private string $supabaseUrl;
    private string $supabaseAnonKey;

    public function __construct()
    {
        $this->supabaseUrl     = rtrim((string) env('SUPABASE_URL', ''), '/');
        $this->supabaseAnonKey = (string) env('SUPABASE_ANON_KEY', '');
    }

    private function db(): ?\PDO
    {
        if ($this->conn === null) {
            try {
                require_once __DIR__ . '/../../config/database.php';
                $this->conn = Database::getInstance()->getConnection();
            } catch (\Throwable $e) {
                error_log('[AngelChoir] AuthModel DB unavailable: ' . $e->getMessage());
                return null;
            }
        }
        return $this->conn;
    }

    // ──────────────────────────────────────────────────────────────
    // Supabase Auth bridge
    // ──────────────────────────────────────────────────────────────

    /**
     * Xác thực email + password qua Supabase Auth API.
     *
     * @return array{user_id:string, email:string, name:string, is_admin:bool}
     * @throws \RuntimeException với message là Supabase error code
     */
    public function login(string $email, string $password): array
    {
        $response = $this->supabasePost(
            '/auth/v1/token?grant_type=password',
            ['email' => $email, 'password' => $password]
        );

        if (isset($response['error_code']) || isset($response['error'])) {
            throw new \RuntimeException($response['error_code'] ?? $response['error'] ?? 'unknown');
        }

        $userId = $response['user']['id']    ?? null;
        $email  = $response['user']['email'] ?? $email;
        $name   = $response['user']['user_metadata']['full_name']
               ?? $response['user']['user_metadata']['name']
               ?? $email;

        if (!$userId) {
            throw new \RuntimeException('invalid_credentials');
        }

        $isAdmin = $this->checkAdmin($userId);

        return [
            'user_id'  => $userId,
            'email'    => $email,
            'name'     => $name,
            'is_admin' => $isAdmin,
        ];
    }

    /**
     * Đăng ký tài khoản mới.
     *
     * @return array{requires_confirmation:bool, user_id:string|null}
     */
    public function register(string $email, string $password, string $fullName): array
    {
        if (!preg_match('/[^\s\p{Cf}]/u', $fullName)) {
            throw new \RuntimeException('blank_full_name');
        }

        $response = $this->supabasePost('/auth/v1/signup', [
            'email'    => $email,
            'password' => $password,
            'data'     => ['full_name' => $fullName],
        ]);

        if (isset($response['error_code']) || isset($response['error'])) {
            throw new \RuntimeException($response['error_code'] ?? $response['error'] ?? 'unknown');
        }

        return [
            'requires_confirmation' => empty($response['session']),
            'user_id'               => $response['user']['id'] ?? null,
            'name'                  => $fullName,
            'email'                 => $email,
        ];
    }

    /**
     * Xác minh OTP email.
     *
     * @return array{user_id:string, email:string, name:string, is_admin:bool}
     */
    public function verifyOtp(string $email, string $token): array
    {
        if (!preg_match('/\A[0-9]{1,10}\z/', $token)) {
            throw new \RuntimeException('invalid_otp_format');
        }

        $response = $this->supabasePost('/auth/v1/verify', [
            'type'  => 'email',
            'email' => $email,
            'token' => $token,
        ]);

        if (isset($response['error_code']) || isset($response['error'])) {
            throw new \RuntimeException($response['error_code'] ?? $response['error'] ?? 'otp_expired');
        }

        $userId = $response['user']['id']    ?? null;
        $name   = $response['user']['user_metadata']['full_name'] ?? $email;

        if (!$userId) throw new \RuntimeException('otp_expired');

        return [
            'user_id'  => $userId,
            'email'    => $response['user']['email'] ?? $email,
            'name'     => $name,
            'is_admin' => $this->checkAdmin($userId),
        ];
    }

    /**
     * Gửi lại email xác nhận.
     */
    public function resendConfirmation(string $email): void
    {
        $response = $this->supabasePost('/auth/v1/resend', [
            'type'  => 'signup',
            'email' => $email,
        ]);

        if (isset($response['error_code']) || isset($response['error'])) {
            throw new \RuntimeException($response['error_code'] ?? $response['error'] ?? 'unknown');
        }
    }

    // ──────────────────────────────────────────────────────────────
    // Phân quyền nội bộ (DB)
    // ──────────────────────────────────────────────────────────────

    /**
     * Kiểm tra user có trong choir_private.admins không.
     */
    public function checkAdmin(string $userId): bool
    {
        $conn = $this->db();
        if (!$conn) {
            return false;
        }
        try {
            $stmt = $conn->prepare(
                'SELECT 1 FROM choir_private.admins WHERE user_id = :uid LIMIT 1'
            );
            $stmt->execute([':uid' => $userId]);
            return $stmt->fetchColumn() !== false;
        } catch (\PDOException) {
            return false;
        }
    }

    // ──────────────────────────────────────────────────────────────
    // HTTP helper
    // ──────────────────────────────────────────────────────────────

    private function supabasePost(string $path, array $body): array
    {
        if (!$this->supabaseUrl || !$this->supabaseAnonKey) {
            throw new \RuntimeException('SUPABASE_URL hoặc SUPABASE_ANON_KEY chưa được cấu hình.');
        }

        $ch = curl_init($this->supabaseUrl . $path);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($body),
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'apikey: ' . $this->supabaseAnonKey,
                'Authorization: Bearer ' . $this->supabaseAnonKey,
            ],
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $result  = curl_exec($ch);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($curlErr) {
            throw new \RuntimeException('Không thể kết nối đến máy chủ xác thực: ' . $curlErr);
        }

        $decoded = json_decode($result, true);
        return is_array($decoded) ? $decoded : ['error' => 'invalid_response'];
    }
}
