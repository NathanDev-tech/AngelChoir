<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/AttendanceModel.php';

/**
 * AttendanceController — điểm danh theo buổi tập / thánh lễ.
 *
 * Routes:
 *   GET  /api/attendance/event/{eventId}  → forEvent() [admin]  — toàn bộ điểm danh 1 buổi
 *   POST /api/attendance/save             → save()     [admin]  — lưu batch idempotent
 *   GET  /api/attendance/me               → me()       [auth]   — chuyên cần cá nhân
 *   GET  /api/attendance/stats            → stats()    [admin]  — thống kê tất cả ca viên
 */
class AttendanceController extends BaseController
{
    private AttendanceModel $model;

    public function __construct()
    {
        $this->model = new AttendanceModel();
    }

    // GET /api/attendance/event/{eventId}
    public function forEvent(string $eventId): never
    {
        $this->requireMethod('GET');
        $this->requireAdmin();

        try {
            $data = $this->model->forEvent($eventId);
        } catch (\RuntimeException $e) {
            $this->fail($e->getMessage(), 404);
        }

        $this->ok($data);
    }

    // POST /api/attendance/save
    public function save(): never
    {
        $this->requireMethod('POST');
        $this->requireAdmin();

        $body      = $this->getBody();
        $eventId   = $this->field($body, 'event_id');
        $version   = isset($body['version']) ? (int) $body['version'] : -1;
        $requestId = $this->field($body, 'request_id');
        $rows      = $body['rows'] ?? [];

        // Validate inputs
        if (!$eventId || !preg_match('/^[0-9a-f-]{36}$/i', $eventId)) {
            $this->fail('event_id không hợp lệ.', 400);
        }
        if ($version < 0) {
            $this->fail('version phải là số nguyên không âm.', 400);
        }
        if (!$requestId || !preg_match('/^[0-9a-f-]{36}$/i', $requestId)) {
            $this->fail('request_id phải là UUID hợp lệ.', 400);
        }
        if (!is_array($rows) || empty($rows)) {
            $this->fail('rows không được rỗng.', 400);
        }

        try {
            $newVersion = $this->model->saveBatch(
                $eventId,
                $version,
                $requestId,
                $rows,
                $this->userId()
            );
        } catch (\InvalidArgumentException $e) {
            $this->fail($e->getMessage(), 400);
        } catch (\RuntimeException $e) {
            // version conflict → 409
            $msg = $e->getMessage();
            if (str_contains($msg, 'thay đổi trên thiết bị') || str_contains($msg, 'Mã lưu')) {
                $this->fail($msg, 409);
            }
            $this->fail($msg, 404);
        }

        $this->ok(['new_version' => $newVersion], 'Đã lưu điểm danh thành công.');
    }

    // GET /api/attendance/me
    public function me(): never
    {
        $this->requireMethod('GET');
        $this->requireAuth();

        $rows = $this->model->forUser($this->userId());
        $this->ok($rows);
    }

    // GET /api/attendance/stats
    public function stats(): never
    {
        $this->requireMethod('GET');
        $this->requireAdmin();

        $data = $this->model->stats();
        $this->ok($data);
    }
}
