<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/MemberModel.php';
require_once __DIR__ . '/../models/EventModel.php';
require_once __DIR__ . '/../models/AttendanceModel.php';
require_once __DIR__ . '/../models/AnnouncementModel.php';
require_once __DIR__ . '/../models/ApplicationModel.php';

/**
 * AdminController — toàn bộ trang quản trị (render HTML).
 *
 * Mọi method đều gọi checkAdminAuth() đầu tiên.
 * Dùng renderView('admin', ...) để render qua layout admin.
 *
 * Routes:
 *   GET  /admin/dashboard
 *   GET  /admin/members          GET /admin/members/archived
 *   GET  /admin/members/add      POST /admin/members/add
 *   GET  /admin/members/{id}     POST /admin/members/{id}      (edit)
 *   POST /admin/members/manage   (bulk action)
 *   GET  /admin/events           GET /admin/events/archived
 *   GET  /admin/events/add       POST /admin/events/add
 *   GET  /admin/events/{id}      POST /admin/events/{id}
 *   GET  /admin/attendance/{eventId}
 *   GET  /admin/announcements
 *   GET  /admin/announcements/add   POST /admin/announcements/add
 *   GET  /admin/announcements/{id}  POST /admin/announcements/{id}
 *   GET  /admin/applications
 *   GET  /admin/applications/{id}   POST /admin/applications/{id}/review
 *   GET  /admin/profile
 */
class AdminController extends BaseController
{
    private array $models = [];

    public function __get(string $name): object
    {
        if (!isset($this->models[$name])) {
            $class = match ($name) {
                'memberModel'       => 'MemberModel',
                'eventModel'        => 'EventModel',
                'attendanceModel'   => 'AttendanceModel',
                'announcementModel' => 'AnnouncementModel',
                'applicationModel'  => 'ApplicationModel',
                default             => throw new \RuntimeException("Unknown property {$name}"),
            };
            $this->models[$name] = new $class();
        }
        return $this->models[$name];
    }

    // ══════════════════════════════════════════════════════════════
    // DASHBOARD
    // ══════════════════════════════════════════════════════════════
    /** Catch up after downtime, once per admin session and ISO week. */
    private function ensureWeeklySchedule(): void
    {
        $week = WeeklySchedule::monday('')->format('Y-m-d');
        if (($_SESSION['schedule_week'] ?? '') === $week) return;
        try {
            $this->eventModel->syncWeeklySchedule();
            $_SESSION['schedule_week'] = $week;
        } catch (Throwable $e) {
            error_log('[schedule] Admin sync failed, code ' . $e->getCode());
            $this->data['schedule_error'] = true;
        }
    }

    public function dashboard(): void
    {
        $this->checkAdminAuth();
        $this->ensureWeeklySchedule();

        $dbUrl        = env('DATABASE_URL') ?: env('SUPABASE_DB_URL');
        $supabaseUrl  = rtrim((string) env('SUPABASE_URL', ''), '/');
        $supabaseKey  = (string) env('SUPABASE_ANON_KEY', '');
        $dbConnected  = true;
        $dbError      = '';

        $voiceCounts          = ['Soprano' => 0, 'Alto' => 0, 'Tenor' => 0, 'Bass' => 0, 'Chưa xếp' => 0];
        $memberTotal          = 0;
        $pendingTotal         = 0;
        $pendingApps          = [];
        $upcomingEvents       = [];
        $recentAnnouncements  = [];
        $attendanceRate       = null;

        try {
            $activeMembers = $this->memberModel->listActive();
            $memberTotal = count($activeMembers);
            foreach ($activeMembers as $m) {
                $vp = $m['voice_part'] ?? 'Chưa xếp';
                $voiceCounts[$vp] = ($voiceCounts[$vp] ?? 0) + 1;
            }

            $pendingResult = $this->applicationModel->list(
                userId: '', isAdmin: true, status: 'pending', archived: false, page: 1, limit: 5
            );
            $pendingTotal = $pendingResult['total'];
            $pendingApps  = $pendingResult['data'];

            $upcoming = $this->eventModel->list(limit: 5);
            $upcomingEvents = $upcoming['data'];
            $recentAnnouncements = $this->announcementModel->list(isAdmin: true, archived: false, page: 1, limit: 4)['data'];

            $attStats     = $this->attendanceModel->stats();
            $totalPresent = 0;
            $totalRecords = 0;
            foreach ($attStats as $st) {
                $totalPresent += (int) ($st['present'] ?? 0);
                $totalRecords += (int) ($st['total']   ?? 0);
            }
            $attendanceRate = $totalRecords > 0 ? (int) round(($totalPresent / $totalRecords) * 100) : null;
        } catch (\Throwable $e) {
            $dbConnected = false;
            $dbError     = $e->getMessage();
        }

        $this->data['stats'] = [
            'total_members'   => $memberTotal,
            'pending_apps'    => $pendingTotal,
            'upcoming_events' => $upcoming['total'] ?? 0,
            'attendance_rate' => $attendanceRate,
        ];
        $this->data['connection_info'] = [
            'db_connected'  => $dbConnected,
            'db_mode'       => $dbUrl ? 'Supabase PostgreSQL' : ('Local PostgreSQL (' . env('DB_HOST', 'localhost') . ')'),
            'db_error'      => $dbError,
            'supabase_auth' => ($supabaseUrl !== '' && $supabaseKey !== ''),
            'supabase_host' => $supabaseUrl ? (parse_url($supabaseUrl, PHP_URL_HOST) ?: '') : '',
        ];
        $this->data['pending_apps_count']   = $pendingTotal;
        $this->data['pending_applications'] = $pendingApps;
        $this->data['voice_counts']         = $voiceCounts;
        $this->data['upcoming_events']      = $upcomingEvents;
        $this->data['recent_announcements'] = $recentAnnouncements;

        $this->renderView('admin', 'dashboard', 'Bảng điều hành', 'dashboard');
    }

    public function seedSampleData(): void
    {
        $this->checkAdminAuth();
        $this->requirePost();

        $existingMembers = $this->memberModel->list(archived: false, page: 1, limit: 1);
        $existingEvents  = $this->eventModel->list(period: 'all', archived: false, page: 1, limit: 1);
        if ($existingMembers['total'] > 0 || $existingEvents['total'] > 0) {
            $this->redirect('/admin/dashboard');
        }

        $sampleMembers = [
            ['roster_no'=>1,'saint_name'=>'Maria','name'=>'Nguyễn Ngọc Minh Anh','voice_part'=>'Soprano','duty'=>'Bè trưởng','roster_status'=>'Hoạt động','phone'=>'0901234001'],
            ['roster_no'=>2,'saint_name'=>'Têrêsa','name'=>'Trần Thị Thanh Tâm','voice_part'=>'Soprano','duty'=>'Ca viên','roster_status'=>'Hoạt động','phone'=>'0901234002'],
            ['roster_no'=>3,'saint_name'=>'Anna','name'=>'Lê Hoàng Bảo Ngọc','voice_part'=>'Alto','duty'=>'Bè trưởng','roster_status'=>'Hoạt động','phone'=>'0901234003'],
            ['roster_no'=>4,'saint_name'=>'Cêcilia','name'=>'Phạm Thị Thảo Vy','voice_part'=>'Alto','duty'=>'Đệm đàn','roster_status'=>'Hoạt động','phone'=>'0901234004'],
            ['roster_no'=>5,'saint_name'=>'Giuse','name'=>'Hoàng Minh Tuấn','voice_part'=>'Tenor','duty'=>'Ca trưởng','roster_status'=>'Hoạt động','phone'=>'0901234005'],
            ['roster_no'=>6,'saint_name'=>'Phêrô','name'=>'Đặng Quốc Bảo','voice_part'=>'Tenor','duty'=>'Ca viên','roster_status'=>'Hoạt động','phone'=>'0901234006'],
            ['roster_no'=>7,'saint_name'=>'Phaolô','name'=>'Vũ Đình Khôi','voice_part'=>'Bass','duty'=>'Bè trưởng','roster_status'=>'Hoạt động','phone'=>'0901234007'],
            ['roster_no'=>8,'saint_name'=>'Gioan','name'=>'Ngô Thành Đạt','voice_part'=>'Bass','duty'=>'Ca viên','roster_status'=>'Hoạt động','phone'=>'0901234008'],
        ];
        foreach ($sampleMembers as $sm) {
            $this->memberModel->create($sm);
        }

        $nextWeek = WeeklySchedule::monday('')->modify('+7 days');
        $slots = WeeklySchedule::slots($nextWeek);
        $practice = $slots['rehearsal-' . $nextWeek->modify('+3 days')->format('Y-m-d')];
        $mass = $slots['liturgy-' . $nextWeek->format('Y-m-d')] + [
            'entrance'    => 'Ca Nhập Lễ — Tiến Bước Vào Đền Thánh',
            'psalm'       => 'Đáp Ca — Chúa Là Mục Tử',
            'alleluia'    => 'Alleluia — Lời Chúa Hằng Sống',
            'offertory'   => 'Dâng Lễ — Của Lễ Tình Yêu',
            'communion'   => 'Hiệp Lễ — Lắng Nghe Lời Chúa',
            'recessional' => 'Kết Lễ — Khúc Ca Tạ Ơn',
        ];
        $this->eventModel->insertSlots([$practice, $mass]);

        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        $annId = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));

        $this->announcementModel->publish(
            $annId,
            $_SESSION['UserID'],
            'Thông báo lịch tập hát tuần này',
            "Kính gửi quý ca viên Ca Đoàn Thiên Thần,\n\nCa đoàn tập hát vào " . WeeklySchedule::summary('rehearsal')
                . '. Hát lễ từ ' . WeeklySchedule::summary('liturgy') . '.',
            true
        );

        $this->redirect('/admin/dashboard?seeded=1');
    }

    // ══════════════════════════════════════════════════════════════
    // MEMBERS
    // ══════════════════════════════════════════════════════════════
    public function members(): void
    {
        $this->checkAdminAuth();
        $archived = ($_GET['archived'] ?? '0') === '1';
        [$page, $limit] = $this->pagination();

        $result = $this->memberModel->list(
            archived:     $archived,
            voicePart:    $_GET['voice_part']    ?? '',
            rosterStatus: $_GET['roster_status'] ?? '',
            memberClass:  $_GET['member_class']  ?? '',
            search:       $_GET['search']        ?? '',
            page:         $page,
            limit:        50
        );

        $this->data['members']  = $result['data'];
        $this->data['paging']   = $result;
        $this->data['archived'] = $archived;
        $this->data['filters']  = $_GET;

        $this->renderView('admin', 'members', 'Danh sách ca viên', 'members');
    }

    public function memberAdd(): void
    {
        $this->checkAdminAuth();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $id = $this->memberModel->create($_POST);
                $this->redirect('/admin/members/' . $id . '?saved=1');
            } catch (\InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }

        $this->data['error']  = $error;
        $this->data['member'] = null;
        $this->renderView('admin', 'member-form', 'Thêm ca viên', 'members');
    }

    public function memberEdit(string $id): void
    {
        $this->checkAdminAuth();
        $member = $this->memberModel->findById($id);
        if (!$member) $this->redirect('/admin/members');

        $error = '';
        $saved = !empty($_GET['saved']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['_delete'])) {
                $this->memberModel->manage([$id], 'archive');
                $this->redirect('/admin/members?deleted=1');
            }
            if (isset($_POST['_restore'])) {
                $this->memberModel->manage([$id], 'restore');
                $this->redirect('/admin/members/' . $id . '?saved=1');
            }
            try {
                $this->memberModel->update($id, $_POST);
                $this->redirect('/admin/members/' . $id . '?saved=1');
            } catch (\InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }

        $this->data['linked_account'] = $this->memberModel->getLinkedAccount($id);
        $this->data['member'] = $member;
        $this->data['error']  = $error;
        $this->data['saved']  = $saved;
        $this->renderView('admin', 'member-form', 'Chỉnh sửa ca viên', 'members');
    }

    public function memberManage(): void
    {
        $this->checkAdminAuth();
        $this->requirePost();
        $data   = $this->getRequestData();
        $ids    = $data['ids']    ?? [];
        $action = $data['action'] ?? '';
        $status = $action === 'voice' ? ($data['voice_part'] ?? '') : ($data['status'] ?? '');

        try {
            $count = $this->memberModel->manage($ids, $action, $status);
            $this->responseJson(['success' => true, 'message' => "Đã xử lý {$count} hồ sơ.", 'affected' => $count]);
        } catch (\InvalidArgumentException $e) {
            $this->responseJson(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function memberLinkAccount(string $id): void
    {
        $this->checkAdminAuth();
        $this->requirePost();
        $data   = $this->getRequestData();
        $userId = trim($data['user_id'] ?? '') ?: null;

        try {
            $this->memberModel->linkAccount($id, $userId);
            $this->responseJson(['success' => true, 'message' => 'Đã lưu liên kết tài khoản.']);
        } catch (\RuntimeException $e) {
            $this->responseJson(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }

    // ══════════════════════════════════════════════════════════════
    // EVENTS
    // ══════════════════════════════════════════════════════════════
    public function events(string $kind = ''): void
    {
        $this->checkAdminAuth();
        $this->ensureWeeklySchedule();
        $kind     = $kind ?: ($_GET['kind'] ?? '');
        $archived = ($_GET['archived'] ?? '0') === '1';
        $period = $_GET['period'] ?? 'upcoming';
        $month = $this->query('month');
        if (!is_string($month) || !preg_match('/^[1-9]\d{3}-(0[1-9]|1[0-2])$/D', $month)) $month = '';
        $this->data['month'] = $month;
        [$page]   = $this->pagination();

        $result = $this->eventModel->list(
            kind: $kind, period: $month ? 'upcoming' : $period, month: $month,
            archived: $archived, page: $page, limit: 50
        );

        $this->data['events']   = $result['data'];
        $this->data['paging']   = $result;
        $this->data['kind']     = $kind;
        $this->data['archived'] = $archived;
        $this->data['period']   = $period;

        $title = $kind === 'liturgy' ? 'Lịch phụng vụ' : ($kind === 'rehearsal' ? 'Lịch tập hát' : 'Tất cả lịch');
        $rollcall = $this->query('mode') === 'attendance';
        $this->data['rollcall'] = $rollcall;
        $this->renderView('admin', 'events', $rollcall ? 'Chọn buổi điểm danh' : $title, $rollcall ? 'rollcall' : 'events');
    }

    public function week(): void
    {
        $this->checkAdminAuth();
        $this->ensureWeeklySchedule();
        $monday = WeeklySchedule::monday(is_string($this->query('date')) ? $this->query('date') : '');
        $slots = WeeklySchedule::slots($monday);
        $_SESSION['week_token'] ??= bin2hex(random_bytes(32));
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['token'] ?? '';
            $selected = $_POST['slots'] ?? [];
            if (!is_string($token) || !hash_equals($_SESSION['week_token'], $token)) {
                $this->data['error'] = 'Phiên làm việc đã thay đổi. Vui lòng chọn lại lịch.';
            } elseif (!is_array($selected) || !$selected || array_filter($selected, fn($key) => !is_string($key) || !isset($slots[$key]))) {
                $this->data['error'] = 'Chọn ít nhất một buổi trong tuần này.';
            } else {
                $requested = array_intersect_key($slots, array_flip($selected));
                $added = $this->eventModel->insertSlots($requested);
                $_SESSION['week_result'] = $added;
                $this->redirect('/admin/events/week?date=' . $monday->format('Y-m-d'));
            }
        }
        $this->data['week_result'] = $_SESSION['week_result'] ?? null;
        unset($_SESSION['week_result']);
        $this->data['monday'] = $monday;
        $this->data['events'] = $this->eventModel->forWeek($monday);
        $this->data['auto_end'] = WeeklySchedule::monday('')->modify('+' . WeeklySchedule::WEEKS_AHEAD . ' weeks +6 days');
        $this->data['available'] = $monday > $this->data['auto_end'] ? $this->eventModel->availableSlots($slots) : [];
        $this->renderView('admin', 'week', 'Lịch tuần', 'week');
    }

    private function eventFormData(): array
    {
        $data = $_POST;
        // datetime-local carries wall time without an offset.
        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}(:\d{2})?$/D', $data['starts_at'] ?? '')) {
            $data['starts_at'] .= '+07:00';
        }
        return $data;
    }

    public function eventAdd(): void
    {
        $this->checkAdminAuth();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $id = $this->eventModel->create($this->eventFormData());
                $this->redirect('/admin/events/' . $id . '?saved=1');
            } catch (\InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }

        $this->data['error'] = $error;
        $this->data['event'] = null;
        $this->renderView('admin', 'event-form', 'Thêm lịch', 'events');
    }

    public function eventEdit(string $id): void
    {
        $this->checkAdminAuth();
        $event = $this->eventModel->findById($id);
        if (!$event) $this->redirect('/admin/events');

        $error = '';
        $saved = !empty($_GET['saved']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['_delete'])) {
                $this->eventModel->archive($id, true);
                $this->redirect('/admin/events?deleted=1');
            }
            try {
                if (isset($_POST['_restore'])) {
                    $this->eventModel->archive($id, false);
                } elseif (!$this->eventModel->update($id, $this->eventFormData())) {
                    throw new InvalidArgumentException('Buổi này đã được lưu trữ. Vui lòng kiểm tra lại lịch tuần.');
                }
                $this->redirect('/admin/events/' . $id . '?saved=1');
            } catch (\InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }

        $this->data['event'] = $event;
        $this->data['error'] = $error;
        $this->data['saved'] = $saved;
        $this->renderView('admin', 'event-form', 'Chỉnh sửa lịch', 'events');
    }

    // ══════════════════════════════════════════════════════════════
    // ATTENDANCE
    // ══════════════════════════════════════════════════════════════
    public function attendance(string $eventId): void
    {
        $this->checkAdminAuth();
        $event = $this->eventModel->findById($eventId);
        if (!$event || $event['archived_at']) $this->redirect('/admin/events');

        $attendanceData = $this->attendanceModel->forEvent($eventId);
        $members        = $this->memberModel->listActive();

        // Merge members với attendance rows
        $rowsMap = [];
        foreach ($attendanceData['rows'] as $row) {
            $rowsMap[$row['member_id']] = $row;
        }

        $this->data['event']     = $event;
        $this->data['members']   = $members;
        $this->data['rows_map']  = $rowsMap;
        $this->data['version']   = $attendanceData['version'];

        $this->renderView('admin', 'attendance', 'Điểm danh — ' . $event['title'], 'rollcall');
    }

    public function attendanceSave(string $eventId): void
    {
        $this->checkAdminAuth();
        $this->requirePost();
        $data = $this->getRequestData();

        try {
            $newVersion = $this->attendanceModel->saveBatch(
                $eventId,
                (int) ($data['version'] ?? 0),
                $data['request_id'] ?? '',
                $data['rows'] ?? [],
                $_SESSION['UserID']
            );
            $this->responseJson(['success' => true, 'message' => 'Đã lưu điểm danh.', 'new_version' => $newVersion]);
        } catch (\InvalidArgumentException $e) {
            $this->responseJson(['success' => false, 'message' => $e->getMessage()], 400);
        } catch (\RuntimeException $e) {
            $status = str_contains($e->getMessage(), 'thay đổi') ? 409 : 404;
            $this->responseJson(['success' => false, 'message' => $e->getMessage()], $status);
        }
    }

    public function attendanceStats(): void
    {
        $this->checkAdminAuth();
        $month = $this->query('month');
        if (!is_string($month) || !preg_match('/^[1-9]\d{3}-(0[1-9]|1[0-2])$/D', $month)) $month = '';
        $this->data['month'] = $month;
        $stats = $this->attendanceModel->stats($month);
        $members = $this->memberModel->listActive();

        $this->data['stats']   = $stats;
        $this->data['members'] = $members;
        $this->renderView('admin', 'attendance-stats', 'Thống kê chuyên cần', 'attendance');
    }

    // ══════════════════════════════════════════════════════════════
    // ANNOUNCEMENTS
    // ══════════════════════════════════════════════════════════════
    public function announcements(): void
    {
        $this->checkAdminAuth();
        $archived = ($_GET['archived'] ?? '0') === '1';
        [$page]   = $this->pagination();

        $result = $this->announcementModel->list(isAdmin: true, archived: $archived, page: $page, limit: 20);

        $this->data['items']    = $result['data'];
        $this->data['paging']   = $result;
        $this->data['archived'] = $archived;
        $this->renderView('admin', 'announcements', 'Thông báo', 'announcements');
    }

    public function announcementAdd(): void
    {
        $this->checkAdminAuth();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id     = $_POST['id'] ?? '';
            $title  = trim($_POST['title'] ?? '');
            $body   = trim($_POST['body'] ?? '');
            $pinned = !empty($_POST['pinned']);

            // Sinh UUID mới nếu không có
            if (!$id || !preg_match('/^[0-9a-f-]{36}$/i', $id)) {
                $bytes = random_bytes(16);
                $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
                $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
                $id = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
            }

            try {
                $this->announcementModel->publish($id, $_SESSION['UserID'], $title, $body, $pinned);
                $this->redirect('/admin/announcements?sent=1');
            } catch (\InvalidArgumentException $e) {
                $error = $e->getMessage();
            } catch (\RuntimeException $e) {
                $error = $e->getMessage();
            }
        }

        $this->data['error'] = $error;
        $this->data['item']  = null;
        $this->renderView('admin', 'announcement-form', 'Soạn thông báo', 'announcements');
    }

    public function announcementEdit(string $id): void
    {
        $this->checkAdminAuth();
        $item  = $this->announcementModel->findById($id);
        if (!$item) $this->redirect('/admin/announcements');

        $error = '';
        $saved = !empty($_GET['saved']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['_delete'])) {
                $this->announcementModel->archive($id, true);
                $this->redirect('/admin/announcements');
            }
            if (isset($_POST['_restore'])) {
                $this->announcementModel->archive($id, false);
                $this->redirect('/admin/announcements/' . $id . '?saved=1');
            }
            try {
                $this->announcementModel->edit($id, trim($_POST['title'] ?? ''), trim($_POST['body'] ?? ''), !empty($_POST['pinned']));
                $this->redirect('/admin/announcements/' . $id . '?saved=1');
            } catch (\InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }

        $this->data['item']  = $item;
        $this->data['error'] = $error;
        $this->data['saved'] = $saved;
        $this->renderView('admin', 'announcement-form', 'Chỉnh sửa thông báo', 'announcements');
    }

    public function announcementPin(string $id): void
    {
        $this->checkAdminAuth();
        $this->requirePost();
        $data   = $this->getRequestData();
        $pinned = !empty($data['pinned']);
        $ok     = $this->announcementModel->togglePin($id, $pinned);
        if (!$ok) {
            $this->responseJson(['success' => false, 'message' => 'Không tìm thấy thông báo hoặc đã xóa.'], 404);
        }
        $this->responseJson(['success' => true, 'message' => $pinned ? 'Đã ghim thông báo.' : 'Đã bỏ ghim thông báo.']);
    }

    public function announcementArchive(string $id, bool $archive): void
    {
        $this->checkAdminAuth();
        $this->requirePost();
        $ok = $this->announcementModel->archive($id, $archive);
        if (!$ok) {
            $this->responseJson(['success' => false, 'message' => 'Không tìm thấy thông báo.'], 404);
        }
        $this->responseJson(['success' => true, 'message' => $archive ? 'Đã chuyển thông báo vào mục Đã xóa.' : 'Đã khôi phục thông báo.']);
    }

    // ══════════════════════════════════════════════════════════════
    // APPLICATIONS
    // ══════════════════════════════════════════════════════════════
    public function applications(): void
    {
        $this->checkAdminAuth();
        $status   = $_GET['status']   ?? '';
        $archived = ($_GET['archived'] ?? '0') === '1';
        [$page]   = $this->pagination();

        $result = $this->applicationModel->list(
            userId: '', isAdmin: true, status: $status,
            archived: $archived, page: $page, limit: 30
        );

        $this->data['items']    = $result['data'];
        $this->data['paging']   = $result;
        $this->data['archived'] = $archived;
        $this->data['status']   = $status;
        $this->renderView('admin', 'applications', 'Duyệt đơn', 'applications');
    }

    public function applicationReview(string $id): void
    {
        $this->checkAdminAuth();
        $app = $this->applicationModel->findById($id);
        if (!$app) $this->redirect('/admin/applications');

        $error = '';
        $saved = !empty($_GET['saved']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['_archive'])) {
                $this->applicationModel->archiveApp($id, true);
                $this->redirect('/admin/applications');
            }
            try {
                $this->applicationModel->review($id, trim($_POST['notes'] ?? ''), $_POST['status'] ?? 'pending');
                $this->redirect('/admin/applications/' . $id . '?saved=1');
            } catch (\RuntimeException | \InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }

        $this->data['app']   = $app;
        $this->data['error'] = $error;
        $this->data['saved'] = $saved;
        $this->renderView('admin', 'application-review', 'Xem xét đơn', 'applications');
    }

    // ══════════════════════════════════════════════════════════════
    // PROFILE / 404
    // ══════════════════════════════════════════════════════════════
    public function profile(): void
    {
        $this->checkAdminAuth();
        $this->renderView('admin', 'profile', 'Hồ sơ của tôi', 'profile');
    }

    protected function renderView(
        string $area,
        string $viewName,
        string $pageTitle = '',
        string $activeMenu = ''
    ): never {
        if ($area === 'admin' && !isset($this->data['pending_apps_count']) && $this->isAdmin()) {
            try {
                $pending = $this->applicationModel->list(
                    userId: '', isAdmin: true, status: 'pending', archived: false, page: 1, limit: 1
                );
                $this->data['pending_apps_count'] = $pending['total'] ?? 0;
            } catch (\Throwable) {
                $this->data['pending_apps_count'] = 0;
            }
        }
        parent::renderView($area, $viewName, $pageTitle, $activeMenu);
    }

    public function notFound(): never
    {
        http_response_code(404);
        $this->renderView('admin', '404', 'Không tìm thấy trang', '');
    }
}
