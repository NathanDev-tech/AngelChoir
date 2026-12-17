<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/EventModel.php';

/**
 * EventsController — lịch tập hát & lịch phụng vụ.
 *
 * Routes:
 *   GET    /api/events              → index()   [auth]
 *   GET    /api/events/upcoming     → upcoming()[auth]
 *   GET    /api/events/{id}         → show()    [auth]
 *   POST   /api/events              → store()   [admin]
 *   PUT    /api/events/{id}         → update()  [admin]
 *   DELETE /api/events/{id}         → archive() [admin] (xóa mềm)
 *   POST   /api/events/{id}/restore → restore() [admin]
 */
class EventsController extends BaseController
{
    private EventModel $model;

    public function __construct()
    {
        $this->model = new EventModel();
    }

    // GET /api/events
    public function index(): never
    {
        $this->requireMethod('GET');
        $this->requireAuth();

        [$page, $limit] = $this->pagination();

        $result = $this->model->list(
            kind:     (string) $this->query('kind', ''),
            period:   (string) $this->query('period', 'upcoming'),
            month:    (string) $this->query('month', ''),
            archived: $this->query('archived', '0') === '1',
            page:     $page,
            limit:    $limit
        );

        $this->ok($result);
    }

    // GET /api/events/upcoming
    public function upcoming(): never
    {
        $this->requireMethod('GET');
        $this->requireAuth();

        $limit  = min(20, max(1, (int) $this->query('limit', 5)));
        $events = $this->model->upcoming($limit);
        $this->ok($events);
    }

    // GET /api/events/{id}
    public function show(string $id): never
    {
        $this->requireMethod('GET');
        $this->requireAuth();

        $event = $this->model->findById($id);
        if (!$event) {
            $this->fail('Không tìm thấy lịch.', 404);
        }

        $this->ok($event);
    }

    // POST /api/events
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

        $event = $this->model->findById($id);
        $this->created($event, 'Đã thêm lịch thành công.');
    }

    // PUT /api/events/{id}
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
            $this->fail('Không tìm thấy lịch hoặc lịch đã bị xóa.', 404);
        }

        $event = $this->model->findById($id);
        $this->ok($event, 'Đã lưu lịch.');
    }

    // DELETE /api/events/{id}
    public function archive(string $id): never
    {
        $this->requireMethod('DELETE');
        $this->requireAdmin();

        $ok = $this->model->archive($id, true);
        if (!$ok) {
            $this->fail('Không tìm thấy lịch hoặc lịch đã xóa.', 404);
        }

        $this->ok(null, 'Đã chuyển lịch vào mục Đã xóa.');
    }

    // POST /api/events/{id}/restore
    public function restore(string $id): never
    {
        $this->requireMethod('POST');
        $this->requireAdmin();

        try {
            $ok = $this->model->archive($id, false);
        } catch (InvalidArgumentException $error) {
            $this->fail($error->getMessage(), 409);
        }
        if (!$ok) {
            $this->fail('Không tìm thấy lịch hoặc lịch chưa bị xóa.', 404);
        }

        $event = $this->model->findById($id);
        $this->ok($event, 'Đã khôi phục lịch.');
    }
}
