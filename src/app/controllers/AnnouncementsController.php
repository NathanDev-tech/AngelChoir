<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/AnnouncementModel.php';

/**
 * AnnouncementsController — thông báo / hộp thư ca đoàn.
 *
 * Routes:
 *   GET    /api/announcements              → index()      [auth]
 *   POST   /api/announcements              → publish()    [admin]
 *   PUT    /api/announcements/{id}         → update()     [admin]
 *   PATCH  /api/announcements/{id}/pin     → pin()        [admin]
 *   DELETE /api/announcements/{id}         → archive()    [admin]
 *   POST   /api/announcements/{id}/restore → restore()    [admin]
 *   POST   /api/announcements/{id}/read    → markRead()   [auth]
 *   POST   /api/announcements/read-all     → markAllRead()[auth]
 */
class AnnouncementsController extends BaseController
{
    private AnnouncementModel $model;

    public function __construct()
    {
        $this->model = new AnnouncementModel();
    }

    // GET /api/announcements/{id}
    public function show(string $id): never
    {
        $this->requireMethod('GET');
        $this->requireAuth();

        $item = $this->model->findById($id);
        if (!$item) {
            $this->fail('Không tìm thấy thông báo.', 404);
        }

        // User thường không thấy thông báo đã archived
        if (!$this->isAdmin() && $item['archived_at'] !== null) {
            $this->fail('Không tìm thấy thông báo.', 404);
        }

        $item['is_read'] = in_array($id, $this->model->readIds($this->userId()), true);
        $this->ok($item);
    }

    // GET /api/announcements
    public function index(): never
    {
        $this->requireMethod('GET');
        $this->requireAuth();

        [$page, $limit] = $this->pagination();
        $archived = $this->query('archived', '0') === '1';

        $result  = $this->model->list($this->isAdmin(), $archived, $page, $limit);
        $readIds = $this->model->readIds($this->userId());

        // Đính kèm trạng thái đã đọc vào từng bản ghi
        $readSet = array_flip($readIds);
        $result['data'] = array_map(function (array $item) use ($readSet): array {
            $item['is_read'] = isset($readSet[$item['id']]);
            return $item;
        }, $result['data']);

        $this->ok($result);
    }

    // POST /api/announcements
    public function publish(): never
    {
        $this->requireMethod('POST');
        $this->requireAdmin();

        $body   = $this->getBody();
        $id     = $this->field($body, 'id');
        $title  = $this->field($body, 'title');
        $btext  = $this->field($body, 'body');
        $pinned = !empty($body['pinned']);

        if (!$id || !preg_match('/^[0-9a-f-]{36}$/i', $id)) {
            $this->fail('id thông báo phải là UUID hợp lệ.', 400);
        }

        try {
            $this->model->publish($id, $this->userId(), $title, $btext, $pinned);
        } catch (\InvalidArgumentException $e) {
            $this->fail($e->getMessage(), 400);
        } catch (\RuntimeException $e) {
            $this->fail($e->getMessage(), 409);
        }

        $item = $this->model->findById($id);
        $this->created($item, 'Đã gửi thông báo thành công.');
    }

    // PUT /api/announcements/{id}
    public function update(string $id): never
    {
        $this->requireMethod('PUT');
        $this->requireAdmin();

        $body   = $this->getBody();
        $title  = $this->field($body, 'title');
        $btext  = $this->field($body, 'body');
        $pinned = !empty($body['pinned']);

        try {
            $ok = $this->model->edit($id, $title, $btext, $pinned);
        } catch (\InvalidArgumentException $e) {
            $this->fail($e->getMessage(), 400);
        }

        if (!$ok) {
            $this->fail('Không tìm thấy thông báo hoặc thông báo đã xóa.', 404);
        }

        $item = $this->model->findById($id);
        $this->ok($item, 'Đã lưu thay đổi thông báo.');
    }

    // PATCH /api/announcements/{id}/pin
    public function pin(string $id): never
    {
        $this->requireMethod('PATCH');
        $this->requireAdmin();

        $body   = $this->getBody();
        $pinned = !empty($body['pinned']);

        $ok = $this->model->togglePin($id, $pinned);
        if (!$ok) {
            $this->fail('Không tìm thấy thông báo hoặc thông báo đã xóa.', 404);
        }

        $this->ok(null, $pinned ? 'Đã ghim thông báo.' : 'Đã bỏ ghim thông báo.');
    }

    // DELETE /api/announcements/{id}
    public function archive(string $id): never
    {
        $this->requireMethod('DELETE');
        $this->requireAdmin();

        $ok = $this->model->archive($id, true);
        if (!$ok) {
            $this->fail('Không tìm thấy thông báo hoặc thông báo đã xóa.', 404);
        }

        $this->ok(null, 'Đã chuyển thông báo vào mục Đã xóa.');
    }

    // POST /api/announcements/{id}/restore
    public function restore(string $id): never
    {
        $this->requireMethod('POST');
        $this->requireAdmin();

        $ok = $this->model->archive($id, false);
        if (!$ok) {
            $this->fail('Không tìm thấy thông báo hoặc thông báo chưa bị xóa.', 404);
        }

        $item = $this->model->findById($id);
        $this->ok($item, 'Đã khôi phục thông báo.');
    }

    // POST /api/announcements/{id}/read
    public function markRead(string $id): never
    {
        $this->requireMethod('POST');
        $this->requireAuth();

        $this->model->markRead($id, $this->userId());
        $this->ok(null, 'Đã đánh dấu đã đọc.');
    }

    // POST /api/announcements/read-all
    public function markAllRead(): never
    {
        $this->requireMethod('POST');
        $this->requireAuth();

        $count = $this->model->markAllRead($this->userId());
        $this->ok(['marked' => $count], 'Đã đánh dấu tất cả thông báo là đã đọc.');
    }
}
