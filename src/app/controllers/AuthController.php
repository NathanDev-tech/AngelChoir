<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/AuthModel.php';

/**
 * AuthController — xử lý đăng nhập, đăng xuất, đăng ký, xác minh OTP.
 *
 * Session routes (render HTML redirect):
 *   GET  /login          → loginPage()
 *   POST /login          → loginPage()     ← xử lý form
 *   GET  /logout         → logout()
 *   GET  /register       → registerPage()
 *   POST /register       → registerPage()  ← xử lý form
 *   GET  /admin/login    → adminLoginPage()
 *   POST /admin/login    → adminLoginPage() ← xử lý form
 *   GET  /admin/logout   → adminLogout()
 *
 * JSON API routes (dùng cho SPA / AJAX):
 *   POST /api/auth/login      → apiLogin()
 *   POST /api/auth/register   → apiRegister()
 *   POST /api/auth/verify-otp → apiVerifyOtp()
 *   POST /api/auth/resend     → apiResend()
 *   GET  /api/auth/me         → apiMe()
 */
class AuthController extends BaseController
{
    private AuthModel $authModel;

    public function __construct()
    {
        $this->authModel = new AuthModel();
    }

    // ══════════════════════════════════════════════════════════════
    // SESSION-BASED: trang đăng nhập cho MEMBER/ADMIN
    // ══════════════════════════════════════════════════════════════

    /** GET /login  |  POST /login */
    public function loginPage(): void
    {
        // Đã đăng nhập rồi → đưa về đúng trang
        if ($this->isLoggedIn()) {
            $this->redirect($this->isAdmin() ? '/admin/dashboard' : '/');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data     = $this->getRequestData();
            $email    = trim($data['email'] ?? '');
            $password = $data['password'] ?? '';

            if (!$email || !$password) {
                $error = 'Email và mật khẩu không được để trống.';
            } else {
                try {
                    $result = $this->authModel->login($email, $password);

                    // Admin dùng /admin/login, không cho vào đây
                    if ($result['is_admin']) {
                        $error = 'Tài khoản này thuộc Ban Điều Hành. Vui lòng đăng nhập tại trang quản trị.';
                    } else {
                        $this->startSession($result);
                        $redirect = trim($data['redirect'] ?? $_GET['redirect'] ?? '');
                        if (!$redirect || !str_starts_with($redirect, '/') || str_starts_with($redirect, '//')) {
                            $redirect = '/';
                        }
                        $this->redirect($redirect);
                    }
                } catch (\RuntimeException $e) {
                    $error = $this->mapError($e->getMessage());
                }
            }
        }

        $this->data['error'] = $error;
        $this->renderView('client', 'login', 'Đăng nhập', '');
    }

    /** GET /logout */
    public function logout(): never
    {
        $this->destroySession();
        $this->redirect('/');
    }

    /** GET /register  |  POST /register */
    public function registerPage(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect($this->isAdmin() ? '/admin/dashboard' : '/');
        }

        $error   = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data     = $this->getRequestData();
            $name     = trim($data['name'] ?? '');
            $email    = trim($data['email'] ?? '');
            $password = $data['password'] ?? '';
            $confirm  = $data['password_confirm'] ?? '';

            if (!$name || !$email || !$password) {
                $error = 'Vui lòng điền đầy đủ họ tên, email và mật khẩu.';
            } elseif (mb_strlen($password) < 8) {
                $error = 'Mật khẩu phải có ít nhất 8 ký tự.';
            } elseif ($password !== $confirm) {
                $error = 'Hai mật khẩu không khớp.';
            } else {
                try {
                    $result = $this->authModel->register($email, $password, $name);
                    if ($result['requires_confirmation']) {
                        $success = 'Đăng ký thành công! Vui lòng kiểm tra email để xác nhận tài khoản.';
                    } else {
                        // Tự động đăng nhập
                        $loginResult = $this->authModel->login($email, $password);
                        $this->startSession($loginResult);
                        $redirect = trim($data['redirect'] ?? $_GET['redirect'] ?? '');
                        if (!$redirect || !str_starts_with($redirect, '/') || str_starts_with($redirect, '//')) {
                            $redirect = '/';
                        }
                        $this->redirect($redirect);
                    }
                } catch (\RuntimeException $e) {
                    $error = $this->mapError($e->getMessage());
                }
            }
        }

        $this->data['error']   = $error;
        $this->data['success'] = $success;
        $this->renderView('client', 'register', 'Đăng ký tài khoản', '');
    }

    /** GET /verify-otp  |  POST /verify-otp */
    public function verifyOtpPage(): void
    {
        $error   = '';
        $success = '';
        $email   = trim($_GET['email'] ?? $_POST['email'] ?? '');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data  = $this->getRequestData();
            $email = trim($data['email'] ?? $email);
            $otp   = trim($data['otp'] ?? '');

            if (!$email || !$otp) {
                $error = 'Vui lòng nhập email và mã xác nhận.';
            } else {
                try {
                    $result = $this->authModel->verifyOtp($email, $otp);
                    $this->startSession($result);
                    $this->redirect($result['is_admin'] ? '/admin/dashboard' : '/');
                } catch (\RuntimeException $e) {
                    $error = $this->mapError($e->getMessage());
                }
            }
        }

        $this->data['error']   = $error;
        $this->data['success'] = $success;
        $this->data['email']   = $email;
        $this->renderView('client', 'verify-otp', 'Xác minh email', '');
    }

    /** GET /admin/login  |  POST /admin/login */
    public function adminLoginPage(): void
    {
        if ($this->isAdmin()) {
            $this->redirect('/admin/dashboard');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data     = $this->getRequestData();
            $email    = trim($data['email'] ?? '');
            $password = $data['password'] ?? '';

            if (!$email || !$password) {
                $error = 'Email và mật khẩu không được để trống.';
            } else {
                try {
                    $result = $this->authModel->login($email, $password);

                    if (!$result['is_admin']) {
                        $error = 'Tài khoản không có quyền truy cập trang quản trị.';
                    } else {
                        $this->startSession($result);
                        $this->redirect('/admin/dashboard');
                    }
                } catch (\RuntimeException $e) {
                    $error = $this->mapError($e->getMessage());
                }
            }
        }

        $this->data['error'] = $error;

        // Admin login là standalone page — render trực tiếp, không dùng layout
        extract($this->data, EXTR_SKIP);
        include ROOT_PATH . '/app/views/admin/login.php';
        exit;
    }

    /** GET /admin/logout */
    public function adminLogout(): never
    {
        $this->destroySession();
        $this->redirect('/admin/login');
    }

    // ══════════════════════════════════════════════════════════════
    // JSON API endpoints  (dùng cho AJAX / SPA)
    // ══════════════════════════════════════════════════════════════

    /** POST /api/auth/login */
    public function apiLogin(): never
    {
        $this->requirePost();
        $body     = $this->getBody();
        $email    = $this->field($body, 'email');
        $password = $this->field($body, 'password');

        if (!$email || !$password) $this->fail('Email và mật khẩu không được để trống.');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $this->fail('Email không hợp lệ.');

        try {
            $result = $this->authModel->login($email, $password);
        } catch (\RuntimeException $e) {
            $this->fail($this->mapError($e->getMessage()), 401);
        }

        $token = jwtIssue($result['user_id'], $result['email'], $result['is_admin']);
        $this->ok([
            'token' => $token,
            'user'  => [
                'user_id'  => $result['user_id'],
                'email'    => $result['email'],
                'name'     => $result['name'],
                'is_admin' => $result['is_admin'],
            ],
        ], 'Đăng nhập thành công.');
    }

    /** POST /api/auth/register */
    public function apiRegister(): never
    {
        $this->requirePost();
        $body     = $this->getBody();
        $email    = $this->field($body, 'email');
        $password = $this->field($body, 'password');
        $name     = $this->field($body, 'full_name');

        if (!$email || !$password || !$name) $this->fail('Họ tên, email và mật khẩu không được để trống.');
        if (mb_strlen($password) < 8)         $this->fail('Mật khẩu phải có ít nhất 8 ký tự.');

        try {
            $result = $this->authModel->register($email, $password, $name);
        } catch (\RuntimeException $e) {
            $this->fail($this->mapError($e->getMessage()), 400);
        }

        if ($result['requires_confirmation']) {
            $this->ok(['requires_confirmation' => true], 'Đăng ký thành công. Vui lòng xác nhận email.');
        }

        $token = jwtIssue($result['user_id'], $email, false);
        $this->created(['token' => $token, 'requires_confirmation' => false], 'Đăng ký thành công.');
    }

    /** POST /api/auth/verify-otp */
    public function apiVerifyOtp(): never
    {
        $this->requirePost();
        $body  = $this->getBody();
        $email = $this->field($body, 'email');
        $otp   = $this->field($body, 'token');

        if (!$email || !$otp) $this->fail('Email và mã xác nhận không được để trống.');

        try {
            $result = $this->authModel->verifyOtp($email, $otp);
        } catch (\RuntimeException $e) {
            $this->fail($this->mapError($e->getMessage()), 400);
        }

        $token = jwtIssue($result['user_id'], $result['email'], $result['is_admin']);
        $this->ok(['token' => $token], 'Xác minh email thành công.');
    }

    /** POST /api/auth/resend */
    public function apiResend(): never
    {
        $this->requirePost();
        $body  = $this->getBody();
        $email = $this->field($body, 'email');

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $this->fail('Email không hợp lệ.');

        try {
            $this->authModel->resendConfirmation($email);
        } catch (\RuntimeException $e) {
            $this->fail($this->mapError($e->getMessage()), 400);
        }

        $this->ok(null, 'Đã gửi lại email xác nhận.');
    }

    /** GET /api/auth/me */
    public function apiMe(): never
    {
        $this->requireMethod('GET');
        $this->requireAuth();
        $this->ok([
            'user_id'  => $this->userId(),
            'email'    => $this->user['email'] ?? '',
            'is_admin' => !empty($this->user['is_admin']),
        ]);
    }

    // ══════════════════════════════════════════════════════════════
    // Helpers
    // ══════════════════════════════════════════════════════════════

    private function startSession(array $result): void
    {
        session_regenerate_id(false);
        $_SESSION['UserID'] = $result['user_id'];
        $_SESSION['Name']   = $result['name']     ?? $result['email'];
        $_SESSION['Email']  = $result['email'];
        $_SESSION['Role']   = $result['is_admin'] ? 'admin' : 'member';
        session_write_close();
    }

    private function destroySession(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    private function mapError(string $code): string
    {
        if (str_starts_with($code, 'Không thể') || str_starts_with($code, 'SUPABASE_')) {
            return $code;
        }
        return match ($code) {
            'blank_full_name'              => 'Họ tên không được chỉ gồm khoảng trắng.',
            'invalid_otp_format'           => 'Mã xác nhận chỉ được gồm các chữ số từ 0 đến 9 và dài tối đa 10 ký tự.',
            'invalid_credentials'          => 'Email hoặc mật khẩu chưa đúng.',
            'email_not_confirmed'          => 'Vui lòng xác nhận email trước khi đăng nhập.',
            'signup_disabled'              => 'Đăng ký đang bị tắt. Hãy liên hệ Ban Điều Hành.',
            'user_already_exists',
            'email_exists'                 => 'Email này đã có tài khoản. Hãy đăng nhập.',
            'over_email_send_rate_limit',
            'over_request_rate_limit'      => 'Bạn thao tác quá nhanh. Vui lòng thử lại sau.',
            'otp_expired', 'otp_disabled'  => 'Mã xác nhận đã hết hạn hoặc không đúng.',
            'weak_password'                => 'Mật khẩu chưa đủ mạnh. Hãy chọn mật khẩu khác.',
            default                        => 'Đã xảy ra lỗi. Vui lòng thử lại.',
        };
    }
}
