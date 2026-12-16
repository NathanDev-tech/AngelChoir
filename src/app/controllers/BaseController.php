<?php

require_once __DIR__ . '/../models/WeeklySchedule.php';

/**
 * BaseController — lớp nền cho tất cả controller.
 *
 * Hỗ trợ 2 chế độ response:
 *   A) JSON API  → responseJson() / ok() / fail()   (dùng cho /api/* endpoints)
 *   B) HTML view → renderView() + redirect()         (dùng cho admin/* và client/*)
 *
 * Auth guard:
 *   Session-based → checkAdminAuth() / checkLoginRequired()
 *   JWT-based     → requireAuth() / requireAdmin()   (dùng cho /api/* endpoints)
 */
class BaseController
{
    /** Data truyền vào view — set trong subclass trước khi gọi renderView(). */
    protected array $data = [];

    /** JWT payload — được điền bởi requireAuth() cho /api/* endpoints. */
    protected array $user = [];

    // ══════════════════════════════════════════════════════════════
    // JSON API helpers  (dùng cho /api/*)
    // ══════════════════════════════════════════════════════════════

    protected function responseJson(mixed $data, int $statusCode = 200): never
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    protected function ok(mixed $data = null, string $message = 'Thành công', int $status = 200): never
    {
        $body = ['success' => true, 'message' => $message];
        if ($data !== null) $body['data'] = $data;
        $this->responseJson($body, $status);
    }

    /** Alias của responseJson — dùng cho HealthController và các controller trả raw JSON. */
    protected function json(mixed $data, int $status = 200): never
    {
        $this->responseJson($data, $status);
    }

    protected function created(mixed $data = null, string $message = 'Đã tạo thành công'): never
    {
        $this->ok($data, $message, 201);
    }

    protected function fail(string $message, int $status = 400, ?array $errors = null): never
    {
        $body = ['success' => false, 'message' => $message];
        if ($errors !== null) $body['errors'] = $errors;
        $this->responseJson($body, $status);
    }

    // ══════════════════════════════════════════════════════════════
    // HTML Page helpers  (dùng cho admin/*, client/*)
    // ══════════════════════════════════════════════════════════════

    /**
     * Render một view fragment vào layout wrapper.
     *
     * @param string $area      'admin' | 'client'
     * @param string $viewName  tên file trong views/{area}/{viewName}.php
     * @param string $pageTitle tiêu đề trang (cho <title> và breadcrumb)
     * @param string $activeMenu menu item đang active (cho sidebar highlight)
     */
    protected function renderView(
        string $area,
        string $viewName,
        string $pageTitle = '',
        string $activeMenu = ''
    ): never {
        $this->data['page_title']  = $pageTitle;
        $this->data['active_menu'] = $activeMenu;
        $this->data['session_user'] = [
            'user_id'   => $_SESSION['UserID']   ?? null,
            'name'      => $_SESSION['Name']      ?? '',
            'email'     => $_SESSION['Email']     ?? '',
            'role'      => $_SESSION['Role']      ?? 'member',
            'is_admin'  => ($_SESSION['Role'] ?? '') === 'admin',
        ];

        extract($this->data, EXTR_SKIP);

        // Render nội dung view vào buffer
        ob_start();
        include ROOT_PATH . "/app/views/{$area}/{$viewName}.php";
        $content = ob_get_clean();

        // Render layout wrapper (nhận $content)
        include ROOT_PATH . "/app/views/{$area}/index.php";
        exit;
    }

    protected function redirect(string $url, int $code = 302): never
    {
        if (!headers_sent()) {
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
            header('Pragma: no-cache');
        }
        header('Location: ' . $url, true, $code);
        exit;
    }

    // ══════════════════════════════════════════════════════════════
    // Session-based Auth Guards  (dùng cho page controllers)
    // ══════════════════════════════════════════════════════════════

    protected function isLoggedIn(): bool
    {
        return !empty($_SESSION['UserID']);
    }

    protected function isAdmin(): bool
    {
        return !empty($_SESSION['UserID']) && ($_SESSION['Role'] ?? '') === 'admin';
    }

    /** Chặn page admin — redirect về trang đăng nhập nếu chưa đăng nhập hoặc không phải admin. */
    protected function checkAdminAuth(): void
    {
        if (!$this->isAdmin()) {
            $this->redirect('/admin/login');
        }
    }

    /** Chặn page client yêu cầu đăng nhập. */
    protected function checkLoginRequired(): void
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? '/'));
        }
    }

    // ══════════════════════════════════════════════════════════════
    // JWT-based Auth Guards  (dùng cho /api/* endpoints)
    // ══════════════════════════════════════════════════════════════

    protected function requireAuth(): void
    {
        $token = jwtFromHeader();
        if (!$token) {
            $this->fail('Vui lòng đăng nhập để thực hiện thao tác này.', 401);
        }
        $payload = jwtDecode($token);
        if (!$payload) {
            $this->fail('Phiên đăng nhập đã hết hạn hoặc không hợp lệ. Hãy đăng nhập lại.', 401);
        }
        $this->user = $payload;
    }

    protected function requireAdminJwt(): void
    {
        $this->requireAuth();
        if (empty($this->user['is_admin'])) {
            $this->fail('Bạn không có quyền thực hiện thao tác này.', 403);
        }
    }

    /** Alias cho các API controller gọi $this->requireAdmin(). */
    protected function requireAdmin(): void
    {
        $this->requireAdminJwt();
    }

    protected function userId(): string
    {
        return (string) ($this->user['sub'] ?? $_SESSION['UserID'] ?? '');
    }

    // ══════════════════════════════════════════════════════════════
    // Request helpers
    // ══════════════════════════════════════════════════════════════

    protected function getRequestData(): array
    {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) $data = $_POST;
        return $data ?: [];
    }

    protected function getBody(): array
    {
        return $this->getRequestData();
    }

    protected function field(array $body, string $key, mixed $default = ''): mixed
    {
        $value = $body[$key] ?? $default;
        return is_string($value) ? trim($value) : $value;
    }

    protected function query(string $key, mixed $default = null): mixed
    {
        $value = $_GET[$key] ?? $default;
        return is_string($value) ? trim($value) : $value;
    }

    protected function pagination(): array
    {
        return [
            max(1, (int) ($this->query('page', 1))),
            min(200, max(1, (int) ($this->query('limit', 50)))),
        ];
    }

    protected function requireMethod(string ...$methods): void
    {
        if (!in_array($_SERVER['REQUEST_METHOD'], $methods, true)) {
            $this->fail('Phương thức không hỗ trợ.', 405);
        }
    }

    protected function requirePost(): void
    {
        $this->requireMethod('POST');
    }

    protected function uuidSegment(array $segments, int $index, string $name = 'id'): string
    {
        $value = $segments[$index] ?? '';
        if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $value)) {
            $this->fail("{$name} không hợp lệ.", 400);
        }
        return strtolower($value);
    }
}
