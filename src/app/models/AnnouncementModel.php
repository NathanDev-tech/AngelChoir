<?php

require_once __DIR__ . '/BaseModel.php';

/**
 * AnnouncementModel — thông báo / hộp thư ca đoàn.
 *
 * Schema:
 *   public.choir_announcements (id, author_id, title, body, pinned,
 *                               published_at, archived_at, edited_at)
 *   public.choir_reads         (user_id, announcement_id, read_at)
 *
 * Idempotency khi publish: insert ON CONFLICT DO NOTHING, sau đó verify.
 */
class AnnouncementModel extends BaseModel
{
    // ──────────────────────────────────────────────
    // Đọc
    // ──────────────────────────────────────────────

    /**
     * Lấy danh sách thông báo.
     *
     * Admin: thấy cả archived.
     * User thường: chỉ thấy archived_at IS NULL.
     *
     * Trả về đã sắp xếp: pinned DESC → published_at DESC.
     */
    public function list(bool $isAdmin = false, bool $archived = false, int $page = 1, int $limit = 50): array
    {
        $where  = [];
        $params = [];

        if ($isAdmin && $archived) {
            $where[] = 'archived_at IS NOT NULL';
        } elseif ($isAdmin && !$archived) {
            $where[] = '1=1'; // admin đang xem tab "Đang hiển thị"
        } else {
            $where[] = 'archived_at IS NULL'; // user thường luôn ẩn archived
        }

        $whereClause = implode(' AND ', $where);

        $sql = "SELECT id, author_id, title, body, pinned, published_at, archived_at, edited_at
                FROM   public.choir_announcements
                WHERE  {$whereClause}
                ORDER  BY pinned DESC, published_at DESC, id DESC";

        return $this->paginate($sql, $params, $page, $limit);
    }

    /**
     * Lấy danh sách announcement_id mà user đã đọc.
     */
    public function readIds(string $userId): array
    {
        $stmt = $this->conn->prepare(
            'SELECT announcement_id FROM public.choir_reads WHERE user_id = :uid'
        );
        $stmt->execute([':uid' => $userId]);
        return array_column($stmt->fetchAll(), 'announcement_id');
    }

    public function findById(string $id): ?array
    {
        $stmt = $this->conn->prepare(
            'SELECT id, author_id, title, body, pinned, published_at, archived_at, edited_at
             FROM   public.choir_announcements
             WHERE  id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // ──────────────────────────────────────────────
    // Ghi
    // ──────────────────────────────────────────────

    /**
     * Đăng thông báo mới (idempotent theo id).
     * Nếu id đã tồn tại với cùng author + title + body → safe retry.
     */
    public function publish(string $id, string $authorId, string $title, string $body, bool $pinned): void
    {
        $title = trim($title);
        $body  = trim($body);

        if (!$title || mb_strlen($title) > 160) {
            throw new \InvalidArgumentException('Tiêu đề không được để trống và tối đa 160 ký tự.');
        }
        if (!$body || mb_strlen($body) > 10000) {
            throw new \InvalidArgumentException('Nội dung không được để trống và tối đa 10000 ký tự.');
        }
        if (!preg_match('/^[0-9a-f-]{36}$/i', $id)) {
            throw new \InvalidArgumentException('id thông báo không hợp lệ.');
        }

        // Idempotent insert
        $stmt = $this->conn->prepare('
            INSERT INTO public.choir_announcements (id, author_id, title, body, pinned)
            VALUES (:id, :author, :title, :body, :pinned)
            ON CONFLICT (id) DO NOTHING
        ');
        $stmt->execute([
            ':id'     => $id,
            ':author' => $authorId,
            ':title'  => $title,
            ':body'   => $body,
            ':pinned' => $pinned ? 'true' : 'false',
        ]);

        // Verify sau insert (đảm bảo nội dung khớp)
        $check = $this->conn->prepare(
            'SELECT 1 FROM public.choir_announcements
             WHERE id = :id AND author_id = :author AND title = :title AND body = :body'
        );
        $check->execute([
            ':id' => $id, ':author' => $authorId,
            ':title' => $title, ':body' => $body,
        ]);
        if (!$check->fetchColumn()) {
            throw new \RuntimeException('Mã thông báo đã được dùng cho nội dung khác.');
        }
    }

    /**
     * Chỉnh sửa thông báo (chỉ admin, chỉ khi chưa archived).
     */
    public function edit(string $id, string $title, string $body, bool $pinned): bool
    {
        $title = trim($title);
        $body  = trim($body);

        if (!$title || mb_strlen($title) > 160) {
            throw new \InvalidArgumentException('Tiêu đề không được để trống và tối đa 160 ký tự.');
        }
        if (!$body || mb_strlen($body) > 10000) {
            throw new \InvalidArgumentException('Nội dung không được để trống và tối đa 10000 ký tự.');
        }

        $stmt = $this->conn->prepare('
            UPDATE public.choir_announcements
            SET    title     = :title,
                   body      = :body,
                   pinned    = :pinned,
                   edited_at = NOW()
            WHERE  id = :id AND archived_at IS NULL
        ');
        $stmt->execute([
            ':id'     => $id,
            ':title'  => $title,
            ':body'   => $body,
            ':pinned' => $pinned ? 'true' : 'false',
        ]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Toggle ghim thông báo.
     */
    public function togglePin(string $id, bool $pinned): bool
    {
        $stmt = $this->conn->prepare('
            UPDATE public.choir_announcements
            SET pinned = :pinned
            WHERE id = :id AND archived_at IS NULL
        ');
        $stmt->execute([':id' => $id, ':pinned' => $pinned ? 'true' : 'false']);
        return $stmt->rowCount() > 0;
    }

    /**
     * Xóa mềm hoặc khôi phục thông báo.
     */
    public function archive(string $id, bool $archive): bool
    {
        $stmt = $archive
            ? $this->conn->prepare(
                'UPDATE public.choir_announcements SET archived_at = NOW()
                 WHERE id = :id AND archived_at IS NULL'
              )
            : $this->conn->prepare(
                'UPDATE public.choir_announcements SET archived_at = NULL
                 WHERE id = :id AND archived_at IS NOT NULL'
              );
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    // ──────────────────────────────────────────────
    // Đọc / đánh dấu đã đọc
    // ──────────────────────────────────────────────

    /**
     * Đánh dấu một thông báo đã đọc (idempotent ON CONFLICT DO NOTHING).
     */
    public function markRead(string $announcementId, string $userId): void
    {
        $stmt = $this->conn->prepare('
            INSERT INTO public.choir_reads (user_id, announcement_id)
            VALUES (:uid, :aid)
            ON CONFLICT DO NOTHING
        ');
        $stmt->execute([':uid' => $userId, ':aid' => $announcementId]);
    }

    /**
     * Đánh dấu tất cả thông báo active là đã đọc.
     */
    public function markAllRead(string $userId): int
    {
        $stmt = $this->conn->prepare('
            INSERT INTO public.choir_reads (user_id, announcement_id)
            SELECT :uid, id FROM public.choir_announcements WHERE archived_at IS NULL
            ON CONFLICT DO NOTHING
        ');
        $stmt->execute([':uid' => $userId]);
        return $stmt->rowCount();
    }
}
