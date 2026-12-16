<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/MemberModel.php';

/**
 * MembersController — quản lý danh sách ca viên.
 *
 * Routes:
 *   GET    /api/members              → index()   [auth]
 *   POST   /api/members              → store()   [admin]
 *   GET    /api/members/active       → active()  [auth]  — dùng cho điểm danh
 *   GET    /api/members/{id}         → show()    [auth]
 *   PUT    /api/members/{id}         → update()  [admin]
 *   POST   /api/members/manage       → manage()  [admin] — archive/restore/status/voice hàng loạt
 *   GET    /api/members/{id}/account → account() [admin] — lấy UUID tài khoản liên kết
 *   POST   /api/members/{id}/account → linkAccount() [admin]
 */
class MembersController extends BaseController
{
    private MemberModel $model;

    public function __construct()
    {
        $this->model = new MemberModel();
    }

    // GET /api/members
    public function index(): never
    {
        $this->requireMethod('GET');
        $this->requireAuth();

        [$page, $limit] = $this->pagination();

        $result = $this->model->list(
            archived:     $this->query('archived', '0') === '1',
            voicePart:    (string) $this->query('voice_part', ''),
            rosterStatus: (string) $this->query('roster_status', ''),
            memberClass:  (string) $this->query('member_class', ''),
            search:       (string) $this->query('search', ''),
            page:         $page,
            limit:        $limit
        );

        $this->ok($result);
    }

    // GET /api/members/active
    public function active(): never
    {
        $this->requireMethod('GET');
        $this->requireAuth();

        $members = $this->model->listActive();
        $this->ok($members);
    }

    // GET /api/members/{id}
    public function show(string $id): never
    {
        $this->requireMethod('GET');
        $this->requireAuth();

        $member = $this->model->findById($id);
        if (!$member) {
            $this->fail('Không tìm thấy hồ sơ ca viên.', 404);
        }

        $this->ok($member);
    }

    // POST /api/members
    public function store(): never
    {
        $this->requireMethod('POST');
        $this->requireAdmin();

        $body = $this->getBody();

        try {
            $id = $this->model->create($body);
        } catch (\InvalidArgumentException $e) {
            $this->fail($e->getMessage(), 400);
        }

        $member = $this->model->findById($id);
        $this->created($member, 'Đã thêm ca viên thành công.');
    }

    // PUT /api/members/{id}
    public function update(string $id): never
    {
        $this->requireMethod('PUT');
        $this->requireAdmin();

        $body = $this->getBody();

        try {
            $updated = $this->model->update($id, $body);
        } catch (\InvalidArgumentException $e) {
            $this->fail($e->getMessage(), 400);
        }

        if (!$updated) {
            $this->fail('Không tìm thấy hồ sơ hoặc hồ sơ đã bị xóa.', 404);
        }

        $member = $this->model->findById($id);
        $this->ok($member, 'Đã lưu hồ sơ ca viên.');
    }

    // POST /api/members/manage
    public function manage(): never
    {
        $this->requireMethod('POST');
        $this->requireAdmin();

        $body   = $this->getBody();
        $ids    = $body['ids']    ?? [];
        $action = $body['action'] ?? '';
        $status = $action === 'voice' ? ($body['voice_part'] ?? '') : ($body['status'] ?? '');

        if (!is_array($ids) || empty($ids)) {
            $this->fail('Danh sách id không hợp lệ.', 400);
        }

        // Validate mỗi id là UUID
        foreach ($ids as $id) {
            if (!preg_match('/^[0-9a-f-]{36}$/i', (string) $id)) {
                $this->fail("id không hợp lệ: {$id}", 400);
            }
        }

        try {
            $count = $this->model->manage($ids, $action, $status);
        } catch (\InvalidArgumentException $e) {
            $this->fail($e->getMessage(), 400);
        }

        $messages = [
            'archive' => "Đã xóa {$count} hồ sơ.",
            'restore' => "Đã khôi phục {$count} hồ sơ.",
            'voice'   => "Đã phân bè cho {$count} hồ sơ.",
            'status'  => "Đã đổi trạng thái cho {$count} hồ sơ.",
        ];

        $this->ok(['affected' => $count], $messages[$action] ?? "Đã xử lý {$count} hồ sơ.");
    }

    // GET /api/members/{id}/account
    public function getAccount(string $id): never
    {
        $this->requireMethod('GET');
        $this->requireAdmin();

        try {
            $userId = $this->model->getLinkedAccount($id);
        } catch (\RuntimeException $e) {
            $this->fail($e->getMessage(), 404);
        }

        $this->ok(['user_id' => $userId]);
    }

    // POST /api/members/{id}/account
    public function linkAccount(string $id): never
    {
        $this->requireMethod('POST');
        $this->requireAdmin();

        $body   = $this->getBody();
        $userId = $this->field($body, 'user_id') ?: null;

        if ($userId && !preg_match('/^[0-9a-f-]{36}$/i', $userId)) {
            $this->fail('user_id không hợp lệ.', 400);
        }

        try {
            $this->model->linkAccount($id, $userId);
        } catch (\RuntimeException $e) {
            $this->fail($e->getMessage(), 404);
        }

        $msg = $userId ? 'Đã liên kết tài khoản với hồ sơ.' : 'Đã gỡ liên kết tài khoản.';
        $this->ok(null, $msg);
    }
}
