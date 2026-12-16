<?php

require_once __DIR__ . '/BaseController.php';

/**
 * ClientController — tất cả trang dành cho thành viên ca đoàn.
 *
 * Khởi tạo model theo nhu cầu (lazy) và xử lý an toàn khi DB/Supabase
 * chưa được kết nối để các trang công khai vẫn hiển thị đẹp mắt.
 */
class ClientController extends BaseController
{
    private ?EventModel        $eventModel        = null;
    private ?AnnouncementModel $announcementModel = null;
    private ?ApplicationModel  $applicationModel  = null;
    private ?AttendanceModel   $attendanceModel   = null;
    private ?MemberModel       $memberModel       = null;

    private function events(): EventModel
    {
        if (!$this->eventModel) {
            require_once __DIR__ . '/../models/EventModel.php';
            $this->eventModel = new EventModel();
        }
        return $this->eventModel;
    }

    private function announcements(): AnnouncementModel
    {
        if (!$this->announcementModel) {
            require_once __DIR__ . '/../models/AnnouncementModel.php';
            $this->announcementModel = new AnnouncementModel();
        }
        return $this->announcementModel;
    }

    private function applications(): ApplicationModel
    {
        if (!$this->applicationModel) {
            require_once __DIR__ . '/../models/ApplicationModel.php';
            $this->applicationModel = new ApplicationModel();
        }
        return $this->applicationModel;
    }

    private function attendance(): AttendanceModel
    {
        if (!$this->attendanceModel) {
            require_once __DIR__ . '/../models/AttendanceModel.php';
            $this->attendanceModel = new AttendanceModel();
        }
        return $this->attendanceModel;
    }

    private function members(): MemberModel
    {
        if (!$this->memberModel) {
            require_once __DIR__ . '/../models/MemberModel.php';
            $this->memberModel = new MemberModel();
        }
        return $this->memberModel;
    }

    // ── Dữ liệu chung cho mọi trang client ──────────────────────
    private function loadCommonData(): void
    {
        $this->data['unread_count'] = 0;
        $this->data['db_connected'] = true;

        if ($this->isLoggedIn()) {
            try {
                $userId  = $_SESSION['UserID'];
                $anns    = $this->announcements()->list(false, false, 1, 100);
                $reads   = $this->announcements()->readIds($userId);
                $readSet = array_flip($reads);

                $unread = array_filter($anns['data'], fn($a) =>
                    !$a['archived_at'] && !isset($readSet[$a['id']]));

                $this->data['unread_count'] = count($unread);
            } catch (\Throwable) {
                $this->data['db_connected'] = false;
            }
        }
    }

    // ══════════════════════════════════════════════════════════════
    // TRANG CHỦ
    // ══════════════════════════════════════════════════════════════
    public function home(): void
    {
        $this->loadCommonData();

        $upcomingEvents    = [];
        $announcements     = [];
        $memberCount       = null;
        try {
            $upcomingEvents    = $this->events()->list(limit: 5, includeWeekly: true)['data'];
            $memberResult      = $this->members()->list(archived: false, page: 1, limit: 1);
            $memberCount       = $memberResult['total'];

            $annResult         = $this->announcements()->list(false, false, 1, 3);
            $announcements     = $annResult['data'];

            if ($this->isLoggedIn()) {
                $reads   = $this->announcements()->readIds($_SESSION['UserID']);
                $readSet = array_flip($reads);
                foreach ($announcements as &$a) {
                    $a['is_read'] = isset($readSet[$a['id']]);
                }
                unset($a);
            }
        } catch (\Throwable) {
            $this->data['db_connected'] = false;
        }

        $this->data['member_count']       = $memberCount;
        $this->data['upcoming_events']    = $upcomingEvents;
        $this->data['announcements']      = $announcements;

        $this->renderView('client', 'home', 'Ca Đoàn Thiên Thần', 'home');
    }

    // ══════════════════════════════════════════════════════════════
    // LỊCH PHỤNG VỤ & LỊCH TẬP HÁT
    // ══════════════════════════════════════════════════════════════
    public function schedule(): void
    {
        $this->loadCommonData();

        $kind = $_GET['kind'] ?? '';
        $period = $_GET['period'] ?? 'upcoming';
        $month = $_GET['month'] ?? '';
        $calendar = ($_GET['view'] ?? '') === 'calendar';
        [$page] = $this->pagination();

        if (!in_array($kind, ['liturgy', 'rehearsal'], true)) $kind = '';
        if (!in_array($period, ['past', 'all', 'upcoming'], true)) $period = 'upcoming';
        if (!is_string($month) || !preg_match('/^[1-9]\d{3}-(0[1-9]|1[0-2])$/D', $month)) {
            $month = '';
        }
        if ($calendar && !$month) {
            $month = (new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh')))->format('Y-m');
        }

        try {
            $result = $this->events()->list(
                kind: $kind, period: $month ? 'upcoming' : $period, month: $month,
                page: $calendar ? 1 : $page, limit: $calendar ? 200 : 30, includeWeekly: true
            );
            // A month may span multiple pages even at the model's maximum page size.
            if ($calendar) {
                for ($next = 2; $next <= $result['pages']; $next++) {
                    $batch = $this->events()->list(kind: $kind, month: $month, page: $next, limit: 200, includeWeekly: true);
                    array_push($result['data'], ...$batch['data']);
                }
            }
        } catch (\Throwable) {
            $this->data['db_connected'] = false;
            $result = ['data' => [], 'total' => 0, 'page' => 1, 'pages' => 0];
        }

        $this->data['calendar'] = $calendar;
        $this->data['events'] = $result['data'];
        $this->data['paging'] = $result;
        $this->data['kind']   = $kind;
        $this->data['period'] = $period;
        $this->data['month']  = $month;

        $this->renderView('client', 'schedule', 'Lịch ca đoàn', 'schedule');
    }

    // ══════════════════════════════════════════════════════════════
    // HỘP THƯ / THÔNG BÁO
    // ══════════════════════════════════════════════════════════════
    public function inbox(): void
    {
        $this->loadCommonData();

        [$page] = $this->pagination();
        $result = ['data' => [], 'total' => 0, 'page' => 1, 'limit' => 20, 'pages' => 0];
        $items  = [];

        try {
            $result = $this->announcements()->list(false, false, $page, 20);
            $items  = $result['data'];

            if ($this->isLoggedIn()) {
                $reads   = $this->announcements()->readIds($_SESSION['UserID']);
                $readSet = array_flip($reads);
                foreach ($items as &$item) {
                    $item['is_read'] = isset($readSet[$item['id']]);
                }
                unset($item);
            }
        } catch (\Throwable) {
            $this->data['db_connected'] = false;
        }

        $this->data['items']  = $items;
        $this->data['paging'] = $result;
        $this->renderView('client', 'inbox', 'Thông báo ca đoàn', 'inbox');
    }

    public function markRead(string $id): void
    {
        if (!$this->isLoggedIn()) {
            $this->responseJson(['success' => false, 'message' => 'Chưa đăng nhập.'], 401);
        }
        $this->announcements()->markRead($id, $_SESSION['UserID']);
        $this->responseJson(['success' => true, 'message' => 'Đã đánh dấu đã đọc.']);
    }

    public function markAllRead(): void
    {
        if (!$this->isLoggedIn()) {
            $this->responseJson(['success' => false, 'message' => 'Chưa đăng nhập.'], 401);
        }
        $count = $this->announcements()->markAllRead($_SESSION['UserID']);
        $this->responseJson(['success' => true, 'message' => "Đã đọc {$count} thông báo."]);
    }

    // ══════════════════════════════════════════════════════════════
    // CHUYÊN CẦN CÁ NHÂN
    // ══════════════════════════════════════════════════════════════
    public function myAttendance(): void
    {
        $this->checkLoginRequired();
        $this->loadCommonData();

        $rows = [];
        try {
            $rows = $this->attendance()->forUser($_SESSION['UserID']);
        } catch (\Throwable) {
            $this->data['db_connected'] = false;
        }

        $present = array_filter($rows, fn($r) => $r['status'] === 'present');
        $this->data['rows']          = $rows;
        $this->data['total']         = count($rows);
        $this->data['present_count'] = count($present);

        $this->renderView('client', 'my-attendance', 'Chuyên cần của tôi', 'attendance');
    }

    // ══════════════════════════════════════════════════════════════
    // ĐƠN GIA NHẬP
    // ══════════════════════════════════════════════════════════════
    public function applyPage(): void
    {
        $this->loadCommonData();

        if ($this->isLoggedIn()) {
            try {
                $existing = $this->applications()->list(
                    userId: $_SESSION['UserID'], isAdmin: false,
                    status: 'pending', archived: false, page: 1, limit: 1
                );
                if ($existing['total'] > 0) {
                    $this->redirect('/don-cua-toi?info=existing');
                }
            } catch (\Throwable) {
                $this->data['db_connected'] = false;
            }
        }

        $error   = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->isLoggedIn()) {
                $error = 'Vui lòng đăng nhập trước khi nộp đơn.';
            } else {
                try {
                    $this->applications()->submit(
                        $_SESSION['UserID'],
                        trim($_POST['name']       ?? ''),
                        trim($_POST['phone']      ?? ''),
                        trim($_POST['motivation'] ?? '')
                    );
                    $success = 'Đã nộp đơn thành công! Ban Điều Hành sẽ liên hệ bạn sớm.';
                } catch (\InvalidArgumentException | \RuntimeException $e) {
                    $error = $e->getMessage();
                } catch (\Throwable) {
                    $error = 'Hiện chưa thể kết nối cơ sở dữ liệu. Vui lòng thử lại sau.';
                    $this->data['db_connected'] = false;
                }
            }
        }

        $this->data['error']        = $error;
        $this->data['success']      = $success;
        $this->data['default_name'] = $_SESSION['Name'] ?? '';
        $this->renderView('client', 'apply', 'Tham gia ca đoàn', 'apply');
    }

    public function myApplication(): void
    {
        $this->checkLoginRequired();
        $this->loadCommonData();

        $items = [];
        try {
            $result = $this->applications()->list(
                userId: $_SESSION['UserID'], isAdmin: false,
                status: '', archived: false, page: 1, limit: 10
            );
            $items = $result['data'];
        } catch (\Throwable) {
            $this->data['db_connected'] = false;
        }

        $this->data['items'] = $items;
        $this->data['info']  = $_GET['info'] ?? '';
        $this->renderView('client', 'my-application', 'Đơn của tôi', 'apply');
    }

    public function withdrawApplication(): void
    {
        $this->checkLoginRequired();
        $this->requirePost();

        $id = trim($_POST['id'] ?? '');
        if (!$id) $this->redirect('/don-cua-toi?error=missing_id');

        try {
            $this->applications()->withdraw($id, $_SESSION['UserID']);
            $this->redirect('/don-cua-toi?withdrawn=1');
        } catch (\RuntimeException $e) {
            $this->redirect('/don-cua-toi?error=' . urlencode($e->getMessage()));
        }
    }

    // ══════════════════════════════════════════════════════════════
    // 404
    // ══════════════════════════════════════════════════════════════
    public function notFound(): never
    {
        http_response_code(404);
        $this->loadCommonData();
        $this->renderView('client', '404', 'Không tìm thấy trang', '');
    }
}
