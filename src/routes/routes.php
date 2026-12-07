<?php

/**
 * routes.php — Bộ định tuyến trung tâm Angel Choir.
 *
 * Hai khu vực:
 *   A) Trang HTML  (admin/* và client pages): render view qua controller
 *   B) JSON API    (/api/*): trả JSON, dùng JWT
 *
 * ROOT_PATH = src/  (dirname(__DIR__) từ src/routes/)
 */

define('ROOT_PATH', dirname(__DIR__));

// ── Load config ───────────────────────────────────────────────────
require_once ROOT_PATH . '/config/env.php';
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/config/cors.php';
require_once ROOT_PATH . '/config/jwt.php';
require_once ROOT_PATH . '/config/error_handler.php';

// ── Load middleware ───────────────────────────────────────────────
require_once ROOT_PATH . '/app/middleware/AuthMiddleware.php';

/**
 * Lazy controller loader — chỉ khởi tạo controller/model cần cho route hiện tại,
 * giúp /api/health và các trang tĩnh không bị lỗi sớm khi DB chưa kết nối.
 */
function controller(string $name): object
{
    static $instances = [];
    if (!isset($instances[$name])) {
        require_once ROOT_PATH . '/app/controllers/BaseController.php';
        require_once ROOT_PATH . '/app/controllers/' . $name . '.php';
        $instances[$name] = new $name();
    }
    return $instances[$name];
}

// ── Đọc request ───────────────────────────────────────────────────
$uri    = '/' . trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

const UUID = '[0-9a-fA-F\-]{36}';

function matchRoute(string $pattern, string $uri): array|false
{
    return preg_match('#^' . $pattern . '$#', $uri, $m) ? $m : false;
}

// ════════════════════════════════════════════════════════════════
// SWAGGER & HEALTH  (không cần auth)
// ════════════════════════════════════════════════════════════════
if ($uri === '/api/health') { controller('HealthController')->check(); }
if ($uri === '/swagger' || $uri === '/docs') {
    header('Content-Type: text/html; charset=utf-8');
    readfile(ROOT_PATH . '/public/swagger.html'); exit;
}
if ($uri === '/openapi.json') {
    header('Content-Type: application/json; charset=utf-8');
    readfile(ROOT_PATH . '/public/openapi.json'); exit;
}

// ════════════════════════════════════════════════════════════════
// ADMIN PAGES  /admin/*
// ════════════════════════════════════════════════════════════════
if ($uri === '/admin' || $uri === '/admin/') {
    header('Location: /admin/dashboard', true, 302); exit;
}
if ($uri === '/admin/login')     { controller('AuthController')->adminLoginPage(); exit; }
if ($uri === '/admin/logout')    { controller('AuthController')->adminLogout();    exit; }
if ($uri === '/admin/dashboard')   { controller('AdminController')->dashboard();      exit; }
if ($uri === '/admin/seed-sample') { controller('AdminController')->seedSampleData(); exit; }
if ($uri === '/admin/profile')     { controller('AdminController')->profile();        exit; }

// Members
if ($uri === '/admin/members')       { controller('AdminController')->members();      exit; }
if ($uri === '/admin/members/add')   { controller('AdminController')->memberAdd();    exit; }
if ($uri === '/admin/members/manage'){ controller('AdminController')->memberManage(); exit; }
if ($m = matchRoute('/admin/members/(' . UUID . ')/account$', $uri)) {
    controller('AdminController')->memberLinkAccount(strtolower($m[1])); exit;
}
if ($m = matchRoute('/admin/members/(' . UUID . ')$', $uri)) {
    controller('AdminController')->memberEdit(strtolower($m[1])); exit;
}

// Events
if ($uri === '/admin/events')     { controller('AdminController')->events();    exit; }
if ($uri === '/admin/events/add') { controller('AdminController')->eventAdd();  exit; }
if ($m = matchRoute('/admin/events/(' . UUID . ')$', $uri)) {
    controller('AdminController')->eventEdit(strtolower($m[1])); exit;
}

// Attendance
if ($uri === '/admin/attendance/stats') { controller('AdminController')->attendanceStats(); exit; }
if ($m = matchRoute('/admin/attendance/(' . UUID . ')/save$', $uri)) {
    controller('AdminController')->attendanceSave(strtolower($m[1])); exit;
}
if ($m = matchRoute('/admin/attendance/(' . UUID . ')$', $uri)) {
    controller('AdminController')->attendance(strtolower($m[1])); exit;
}

// Announcements
if ($uri === '/admin/announcements')      { controller('AdminController')->announcements();    exit; }
if ($uri === '/admin/announcements/add')  { controller('AdminController')->announcementAdd();  exit; }
if ($m = matchRoute('/admin/announcements/(' . UUID . ')/pin$', $uri)) {
    controller('AdminController')->announcementPin(strtolower($m[1])); exit;
}
if ($m = matchRoute('/admin/announcements/(' . UUID . ')/archive$', $uri)) {
    controller('AdminController')->announcementArchive(strtolower($m[1]), true); exit;
}
if ($m = matchRoute('/admin/announcements/(' . UUID . ')/restore$', $uri)) {
    controller('AdminController')->announcementArchive(strtolower($m[1]), false); exit;
}
if ($m = matchRoute('/admin/announcements/(' . UUID . ')$', $uri)) {
    controller('AdminController')->announcementEdit(strtolower($m[1])); exit;
}

// Applications
if ($uri === '/admin/applications') { controller('AdminController')->applications(); exit; }
if ($m = matchRoute('/admin/applications/(' . UUID . ')$', $uri)) {
    controller('AdminController')->applicationReview(strtolower($m[1])); exit;
}

// Admin 404 fallback
if (str_starts_with($uri, '/admin')) { controller('AdminController')->notFound(); }

// ════════════════════════════════════════════════════════════════
// AUTH PAGES  (HTML)
// ════════════════════════════════════════════════════════════════
if ($uri === '/login')      { controller('AuthController')->loginPage();     exit; }
if ($uri === '/logout')     { controller('AuthController')->logout();        exit; }
if ($uri === '/register')   { controller('AuthController')->registerPage();  exit; }
if ($uri === '/verify-otp') { controller('AuthController')->verifyOtpPage(); exit; }

// ════════════════════════════════════════════════════════════════
// CLIENT PAGES  (HTML)
// ════════════════════════════════════════════════════════════════
if ($uri === '/')                  { controller('ClientController')->home();                exit; }
if ($uri === '/lich')              { controller('ClientController')->schedule();            exit; }
if ($uri === '/hop-thu')           { controller('ClientController')->inbox();               exit; }
if ($uri === '/chuyen-can')        { controller('ClientController')->myAttendance();        exit; }
if ($uri === '/gia-nhap')          { controller('ClientController')->applyPage();           exit; }
if ($uri === '/don-cua-toi')       { controller('ClientController')->myApplication();       exit; }
if ($uri === '/don-cua-toi/rut')   { controller('ClientController')->withdrawApplication(); exit; }

// AJAX endpoints dùng session (gọi bởi client JS)
if ($m = matchRoute('/hop-thu/(' . UUID . ')/doc$', $uri)) {
    controller('ClientController')->markRead(strtolower($m[1])); exit;
}
if ($uri === '/hop-thu/doc-tat') { controller('ClientController')->markAllRead(); exit; }

// Admin account info (AJAX)
if ($m = matchRoute('/admin/members/(' . UUID . ')/account-info$', $uri)) {
    $id = strtolower($m[1]);
    require_once ROOT_PATH . '/app/models/MemberModel.php';
    try {
        $model = new MemberModel();
        $uid   = $model->getLinkedAccount($id);
        echo json_encode(['success' => true, 'data' => ['user_id' => $uid]]);
    } catch (\Throwable) {
        echo json_encode(['success' => false, 'data' => ['user_id' => null]]);
    }
    exit;
}

// ════════════════════════════════════════════════════════════════
// JSON API  /api/*  (JWT-based)
// ════════════════════════════════════════════════════════════════
if ($uri === '/api/auth/login')      { controller('AuthController')->apiLogin();      exit; }
if ($uri === '/api/auth/register')   { controller('AuthController')->apiRegister();   exit; }
if ($uri === '/api/auth/verify-otp') { controller('AuthController')->apiVerifyOtp();  exit; }
if ($uri === '/api/auth/resend')     { controller('AuthController')->apiResend();     exit; }
if ($uri === '/api/auth/me')         { controller('AuthController')->apiMe();         exit; }

// Members API
if ($uri === '/api/members' || $uri === '/api/members/') {
    $members = controller('MembersController');
    match ($method) { 'GET' => $members->index(), 'POST' => $members->store(), default => http404() };
}
if ($uri === '/api/members/active')  { controller('MembersController')->active(); exit; }
if ($uri === '/api/members/manage')  { controller('MembersController')->manage(); exit; }
if ($m = matchRoute('/api/members/(' . UUID . ')$', $uri)) {
    $id      = strtolower($m[1]);
    $members = controller('MembersController');
    match ($method) { 'GET' => $members->show($id), 'PUT' => $members->update($id), default => http404() };
}
if ($m = matchRoute('/api/members/(' . UUID . ')/account$', $uri)) {
    $id      = strtolower($m[1]);
    $members = controller('MembersController');
    match ($method) { 'GET' => $members->getAccount($id), 'POST' => $members->linkAccount($id), default => http404() };
}

// Events API
if ($uri === '/api/events' || $uri === '/api/events/') {
    $events = controller('EventsController');
    match ($method) { 'GET' => $events->index(), 'POST' => $events->store(), default => http404() };
}
if ($uri === '/api/events/upcoming') { controller('EventsController')->upcoming(); exit; }
if ($m = matchRoute('/api/events/(' . UUID . ')$', $uri)) {
    $id     = strtolower($m[1]);
    $events = controller('EventsController');
    match ($method) { 'GET' => $events->show($id), 'PUT' => $events->update($id), 'DELETE' => $events->archive($id), default => http404() };
}
if ($m = matchRoute('/api/events/(' . UUID . ')/restore$', $uri)) { controller('EventsController')->restore(strtolower($m[1])); }

// Attendance API
if ($uri === '/api/attendance/save')  { controller('AttendanceController')->save();  exit; }
if ($uri === '/api/attendance/me')    { controller('AttendanceController')->me();    exit; }
if ($uri === '/api/attendance/stats') { controller('AttendanceController')->stats(); exit; }
if ($m = matchRoute('/api/attendance/event/(' . UUID . ')$', $uri)) { controller('AttendanceController')->forEvent(strtolower($m[1])); }

// Announcements API
if ($uri === '/api/announcements' || $uri === '/api/announcements/') {
    $announcements = controller('AnnouncementsController');
    match ($method) { 'GET' => $announcements->index(), 'POST' => $announcements->publish(), default => http404() };
}
if ($uri === '/api/announcements/read-all') { controller('AnnouncementsController')->markAllRead(); exit; }
if ($m = matchRoute('/api/announcements/(' . UUID . ')$', $uri)) {
    $id            = strtolower($m[1]);
    $announcements = controller('AnnouncementsController');
    match ($method) { 'GET' => $announcements->show($id), 'PUT' => $announcements->update($id), 'DELETE' => $announcements->archive($id), default => http404() };
}
if ($m = matchRoute('/api/announcements/(' . UUID . ')/pin$',     $uri)) { controller('AnnouncementsController')->pin(strtolower($m[1])); }
if ($m = matchRoute('/api/announcements/(' . UUID . ')/restore$', $uri)) { controller('AnnouncementsController')->restore(strtolower($m[1])); }
if ($m = matchRoute('/api/announcements/(' . UUID . ')/read$',    $uri)) { controller('AnnouncementsController')->markRead(strtolower($m[1])); }

// Applications API
if ($uri === '/api/applications' || $uri === '/api/applications/') {
    $applications = controller('ApplicationsController');
    match ($method) { 'GET' => $applications->index(), 'POST' => $applications->submit(), default => http404() };
}
if ($m = matchRoute('/api/applications/(' . UUID . ')$', $uri)) {
    $id           = strtolower($m[1]);
    $applications = controller('ApplicationsController');
    match ($method) { 'GET' => $applications->show($id), 'PUT' => $applications->edit($id), 'DELETE' => $applications->archive($id), default => http404() };
}
if ($m = matchRoute('/api/applications/(' . UUID . ')/withdraw$', $uri)) { controller('ApplicationsController')->withdraw(strtolower($m[1])); }
if ($m = matchRoute('/api/applications/(' . UUID . ')/review$',   $uri)) { controller('ApplicationsController')->review(strtolower($m[1])); }
if ($m = matchRoute('/api/applications/(' . UUID . ')/restore$',  $uri)) { controller('ApplicationsController')->restore(strtolower($m[1])); }

// ════════════════════════════════════════════════════════════════
// 404 fallback
// ════════════════════════════════════════════════════════════════
if (str_starts_with($uri, '/api/')) {
    http404();
} else {
    controller('ClientController')->notFound();
}

function http404(): never
{
    http_response_code(404);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Endpoint không tồn tại.'], JSON_UNESCAPED_UNICODE);
    exit;
}
