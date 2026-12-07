<?php

require_once __DIR__ . '/BaseModel.php';

/**
 * ApplicationModel — đơn tham gia ca đoàn.
 *
 * Schema:
 *   public.choir_applications (id, user_id, name, phone, motivation,
 *                              status, created_at, archived_at)
 *   public.choir_interviews   (application_id, notes)
 *
 * Status flow: pending → approved | rejected | withdrawn
 */
class ApplicationModel extends BaseModel
{
    private const STATUSES = ['pending', 'approved', 'rejected', 'withdrawn'];

    // ──────────────────────────────────────────────
    // Đọc
    // ──────────────────────────────────────────────

    /**
     * Lấy danh sách đơn.
     *
     * Admin: thấy tất cả (lọc theo status / archived).
     * User: chỉ thấy đơn của chính mình.
     */
    public function list(
        string $userId = '',
        bool   $isAdmin = false,
        string $status = '',
        bool   $archived = false,
        int    $page = 1,
        int    $limit = 50
    ): array {
        $where  = [];
        $params = [];

        // Phạm vi hiển thị
        $where[] = $archived ? 'a.archived_at IS NOT NULL' : 'a.archived_at IS NULL';

        // Nếu không phải admin → chỉ đơn của chính mình
        if (!$isAdmin) {
            $where[]        = 'a.user_id = :uid';
            $params[':uid'] = $userId;
        }

        if ($status && in_array($status, self::STATUSES, true)) {
            $where[]          = 'a.status = :status';
            $params[':status'] = $status;
        }

        $whereClause = implode(' AND ', $where);

        $sql = "SELECT
                    a.id, a.user_id, a.name, a.phone, a.motivation,
                    a.status, a.created_at, a.archived_at,
                    i.notes AS interview_notes
                FROM   public.choir_applications a
                LEFT   JOIN public.choir_interviews i ON i.application_id = a.id
                WHERE  {$whereClause}
                ORDER  BY
                    CASE a.status WHEN 'pending' THEN 0 ELSE 1 END,
                    a.created_at DESC";

        return $this->paginate($sql, $params, $page, $limit);
    }

    public function findById(string $id): ?array
    {
        $stmt = $this->conn->prepare('
            SELECT
                a.id, a.user_id, a.name, a.phone, a.motivation,
                a.status, a.created_at, a.archived_at,
                i.notes AS interview_notes
            FROM   public.choir_applications a
            LEFT   JOIN public.choir_interviews i ON i.application_id = a.id
            WHERE  a.id = :id
        ');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Kiểm tra user có đơn pending chưa.
     */
    public function hasPending(string $userId): bool
    {
        $stmt = $this->conn->prepare(
            "SELECT 1 FROM public.choir_applications
             WHERE user_id = :uid AND status = 'pending' AND archived_at IS NULL
             LIMIT 1"
        );
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchColumn() !== false;
    }

    // ──────────────────────────────────────────────
    // Ghi — user actions
    // ──────────────────────────────────────────────

    /**
     * Nộp đơn tham gia (chỉ 1 đơn pending mỗi tài khoản).
     * @return string UUID mới
     */
    public function submit(string $userId, string $name, string $phone, string $motivation): string
    {
        $name       = trim($name);
        $phone      = trim($phone);
        $motivation = trim($motivation);

        if (!$name || mb_strlen($name) > 160) {
            throw new \InvalidArgumentException('Họ tên không được để trống và tối đa 160 ký tự.');
        }
        if (!$phone || mb_strlen($phone) > 40) {
            throw new \InvalidArgumentException('Số điện thoại không được để trống và tối đa 40 ký tự.');
        }
        if (!$motivation || mb_strlen($motivation) > 5000) {
            throw new \InvalidArgumentException('Nguyện vọng không được để trống và tối đa 5000 ký tự.');
        }
        if ($this->hasPending($userId)) {
            throw new \RuntimeException('Bạn đang có một đơn chờ duyệt. Không thể nộp thêm.');
        }

        $id   = $this->newUuid();
        $stmt = $this->conn->prepare('
            INSERT INTO public.choir_applications (id, user_id, name, phone, motivation)
            VALUES (:id, :uid, :name, :phone, :motivation)
        ');
        $stmt->execute([
            ':id'         => $id,
            ':uid'        => $userId,
            ':name'       => $name,
            ':phone'      => $phone,
            ':motivation' => $motivation,
        ]);
        return $id;
    }

    /**
     * Chỉnh sửa đơn — chỉ khi đơn còn pending và thuộc về user.
     */
    public function editOwn(string $id, string $userId, string $name, string $phone, string $motivation): bool
    {
        $name       = trim($name);
        $phone      = trim($phone);
        $motivation = trim($motivation);

        if (!$name || mb_strlen($name) > 160) {
            throw new \InvalidArgumentException('Họ tên tối đa 160 ký tự và không được để trống.');
        }
        if (!$phone || mb_strlen($phone) > 40) {
            throw new \InvalidArgumentException('Số điện thoại tối đa 40 ký tự và không được để trống.');
        }
        if (!$motivation || mb_strlen($motivation) > 5000) {
            throw new \InvalidArgumentException('Nguyện vọng tối đa 5000 ký tự và không được để trống.');
        }

        $stmt = $this->conn->prepare("
            UPDATE public.choir_applications
            SET    name = :name, phone = :phone, motivation = :motivation
            WHERE  id = :id AND user_id = :uid AND status = 'pending' AND archived_at IS NULL
        ");
        $stmt->execute([
            ':id'         => $id,
            ':uid'        => $userId,
            ':name'       => $name,
            ':phone'      => $phone,
            ':motivation' => $motivation,
        ]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Rút đơn — chỉ khi đơn còn pending và thuộc về user.
     */
    public function withdraw(string $id, string $userId): bool
    {
        $stmt = $this->conn->prepare("
            UPDATE public.choir_applications
            SET    status = 'withdrawn'
            WHERE  id = :id AND user_id = :uid AND status = 'pending' AND archived_at IS NULL
        ");
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        return $stmt->rowCount() > 0;
    }

    // ──────────────────────────────────────────────
    // Ghi — admin actions
    // ──────────────────────────────────────────────

    /**
     * Duyệt hoặc từ chối đơn, đồng thời lưu ghi chú phỏng vấn.
     *
     * @param string $status 'pending' (chỉ cập nhật notes) | 'approved' | 'rejected'
     */
    public function review(string $id, string $notes, string $status): void
    {
        if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
            throw new \InvalidArgumentException('Trạng thái không hợp lệ.');
        }

        $this->conn->beginTransaction();
        try {
            if ($status !== 'pending') {
                $upd = $this->conn->prepare("
                    UPDATE public.choir_applications
                    SET    status = :status
                    WHERE  id = :id AND status = 'pending' AND archived_at IS NULL
                ");
                $upd->execute([':status' => $status, ':id' => $id]);
                if ($upd->rowCount() === 0) {
                    throw new \RuntimeException('Đơn đã được xử lý hoặc không tồn tại.');
                }
            }

            // Upsert ghi chú phỏng vấn
            $this->conn->prepare('
                INSERT INTO public.choir_interviews (application_id, notes)
                VALUES (:id, :notes)
                ON CONFLICT (application_id) DO UPDATE SET notes = EXCLUDED.notes
            ')->execute([':id' => $id, ':notes' => mb_substr(trim($notes), 0, 10000)]);

            $this->conn->commit();
        } catch (\Throwable $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    /**
     * Archive / unarchive đơn (chỉ đơn đã xử lý xong — không phải pending).
     */
    public function archiveApp(string $id, bool $archive): bool
    {
        $stmt = $archive
            ? $this->conn->prepare(
                "UPDATE public.choir_applications
                 SET archived_at = NOW()
                 WHERE id = :id AND status <> 'pending' AND archived_at IS NULL"
              )
            : $this->conn->prepare(
                "UPDATE public.choir_applications
                 SET archived_at = NULL
                 WHERE id = :id AND archived_at IS NOT NULL"
              );
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    // ──────────────────────────────────────────────
    // Helper
    // ──────────────────────────────────────────────

    private function newUuid(): string
    {
        return $this->conn->query('SELECT gen_random_uuid()')->fetchColumn();
    }
}
