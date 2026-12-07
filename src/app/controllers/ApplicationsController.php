<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/ApplicationModel.php';

/**
 * ApplicationsController — đơn tham gia ca đoàn.
 *
 * Routes:
 *   GET    /api/applications              → index()    [auth]
 *   POST   /api/applications              → submit()   [auth]
 *   GET    /api/applications/{id}         → show()     [auth]
 *   PUT    /api/applications/{id}         → edit()     [auth]  — chỉ chủ sở hữu, còn pending
 *   POST   /api/applications/{id}/withdraw→ withdraw() [auth]  — chỉ chủ sở hữu, còn pending
 *   POST   /api/applications/{id}/review  → review()   [admin]
 *   DELETE /api/applications/{id}         → archive()  [admin]
 *   POST   /api/applications/{id}/restore → restore()  [admin]
 */
class ApplicationsController extends BaseController
{
    private ApplicationModel $model;

    public function __construct()
    {
        $this->model = new ApplicationModel();
    }

    // GET /api/applications
    public function index(): never
    {
        $this->requireMethod('GET');
        $this->requireAuth();

        [$page, $limit] = $this->pagination();

        $result = $this->model->list(
            userId:   $this->userId(),
            isAdmin:  $this->isAdmin(),
            status:   (string) $this->query('status', ''),
            archived: $this->query('archived', '0') === '1',
            page:     $page,
            limit:    $limit
        );

        $this->ok($result);
    }

    // GET /api/applications/{id}
    public function show(string $id): never
    {
        $this->requireMethod('GET');
        $this->requireAuth();

        $app = $this->model->findById($id);

        if (!$app) {
            $this->fail('Không tìm thấy đơn.', 404);
        }

        // User thường chỉ xem đơn của mình
        if (!$this->isAdmin() && $app['user_id'] !== $this->userId()) {
            $this->fail('Bạn không có quyền xem đơn này.', 403);
        }

        $this->ok($app);
    }

    // POST /api/applications
    public function submit(): never
    {
        $this->requireMethod('POST');
        $this->requireAuth();

        $body       = $this->getBody();
        $name       = $this->field($body, 'name');
        $phone      = $this->field($body, 'phone');
        $motivation = $this->field($body, 'motivation');

        try {
            $id = $this->model->submit($this->userId(), $name, $phone, $motivation);
        } catch (\InvalidArgumentException $e) {
            $this->fail($e->getMessage(), 400);
        } catch (\RuntimeException $e) {
            $this->fail($e->getMessage(), 409);
        }

        $app = $this->model->findById($id);
        $this->created($app, 'Đã nộp đơn tham gia thành công.');
    }

    // PUT /api/applications/{id}
    public function edit(string $id): never
    {
        $this->requireMethod('PUT');
        $this->requireAuth();

        $body       = $this->getBody();
        $name       = $this->field($body, 'name');
        $phone      = $this->field($body, 'phone');
        $motivation = $this->field($body, 'motivation');

        try {
            $ok = $this->model->editOwn($id, $this->userId(), $name, $phone, $motivation);
        } catch (\InvalidArgumentException $e) {
            $this->fail($e->getMessage(), 400);
        }

        if (!$ok) {
            $this->fail('Đơn đã được xử lý hoặc bạn không có quyền sửa đơn này.', 403);
        }

        $app = $this->model->findById($id);
        $this->ok($app, 'Đã cập nhật đơn.');
    }

    // POST /api/applications/{id}/withdraw
    public function withdraw(string $id): never
    {
        $this->requireMethod('POST');
        $this->requireAuth();

        $ok = $this->model->withdraw($id, $this->userId());
        if (!$ok) {
            $this->fail('Đơn đã được xử lý hoặc bạn không có quyền rút đơn này.', 403);
        }

        $this->ok(null, 'Đã rút đơn tham gia.');
    }

    // POST /api/applications/{id}/review
    public function review(string $id): never
    {
        $this->requireMethod('POST');
        $this->requireAdmin();

        $body   = $this->getBody();
        $notes  = $this->field($body, 'notes');
        $status = $this->field($body, 'status', 'pending');

        try {
            $this->model->review($id, $notes, $status);
        } catch (\InvalidArgumentException $e) {
            $this->fail($e->getMessage(), 400);
        } catch (\RuntimeException $e) {
            $this->fail($e->getMessage(), 409);
        }

        $app = $this->model->findById($id);
        $msg = match ($status) {
            'approved' => 'Đã duyệt đơn.',
            'rejected' => 'Đã từ chối đơn.',
            default    => 'Đã lưu ghi chú phỏng vấn.',
        };
        $this->ok($app, $msg);
    }

    // DELETE /api/applications/{id}
    public function archive(string $id): never
    {
        $this->requireMethod('DELETE');
        $this->requireAdmin();

        $ok = $this->model->archiveApp($id, true);
        if (!$ok) {
            $this->fail('Không tìm thấy đơn, đơn đang pending, hoặc đã xóa rồi.', 404);
        }

        $this->ok(null, 'Đã lưu trữ đơn.');
    }

    // POST /api/applications/{id}/restore
    public function restore(string $id): never
    {
        $this->requireMethod('POST');
        $this->requireAdmin();

        $ok = $this->model->archiveApp($id, false);
        if (!$ok) {
            $this->fail('Không tìm thấy đơn hoặc đơn chưa bị lưu trữ.', 404);
        }

        $app = $this->model->findById($id);
        $this->ok($app, 'Đã khôi phục đơn.');
    }
}
