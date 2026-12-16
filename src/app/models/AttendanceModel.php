<?php

require_once __DIR__ . '/BaseModel.php';

/**
 * AttendanceModel — điểm danh theo buổi tập / thánh lễ.
 *
 * Schema:
 *   public.choir_attendance (event_id, member_id, status, note, recorded_by, updated_at)
 *   public.choir_events     (id, ..., attendance_version)
 *   choir_private.attendance_batches (request_id, event_id, author_id, payload, base_version, result_version)
 *
 * Mô hình idempotency:
 *   Mỗi lần lưu gửi kèm request_id (UUID). Nếu request_id đã tồn tại
 *   với cùng event + author + payload → trả version cũ (safe retry).
 *   Nếu request_id đã dùng cho nội dung khác → lỗi 409.
 */
class AttendanceModel extends BaseModel
{
    private const VALID_STATUSES = ['present', 'excused', 'absent'];

    // ──────────────────────────────────────────────
    // Đọc
    // ──────────────────────────────────────────────

    /**
     * Lấy toàn bộ điểm danh cho một sự kiện kèm version hiện tại.
     *
     * @return array{version: int, rows: array}
     */
    public function forEvent(string $eventId): array
    {
        // Lấy attendance_version
        $vStmt = $this->conn->prepare(
            'SELECT attendance_version FROM public.choir_events
             WHERE id = :id AND archived_at IS NULL'
        );
        $vStmt->execute([':id' => $eventId]);
        $version = $vStmt->fetchColumn();
        if ($version === false) {
            throw new \RuntimeException('Buổi phục vụ không tồn tại hoặc đã xóa.');
        }

        // Lấy các hàng điểm danh
        $stmt = $this->conn->prepare(
            'SELECT member_id, status, note, updated_at
             FROM   public.choir_attendance
             WHERE  event_id = :eid
             ORDER  BY member_id'
        );
        $stmt->execute([':eid' => $eventId]);

        return [
            'version' => (int) $version,
            'rows'    => $stmt->fetchAll(),
        ];
    }

    /**
     * Lấy điểm danh của user hiện tại (xem chuyên cần cá nhân).
     *
     * @param string $userId UUID tài khoản
     */
    public function forUser(string $userId): array
    {
        $stmt = $this->conn->prepare('
            SELECT
                ca.event_id,
                ca.member_id,
                ca.status,
                ca.note,
                ca.updated_at,
                ce.title   AS event_title,
                ce.starts_at AS event_starts_at,
                ce.kind    AS event_kind
            FROM   public.choir_attendance ca
            JOIN   public.choir_events     ce ON ce.id = ca.event_id AND ce.archived_at IS NULL
            JOIN   choir_private.member_accounts ma ON ma.member_id = ca.member_id
            WHERE  ma.user_id = :uid
            ORDER  BY ca.updated_at DESC, ca.event_id
        ');
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    /**
     * Thống kê chuyên cần tất cả ca viên (admin).
     *
     * @return array member_id → {present, excused, absent, total}
     */
    public function stats(string $month = ''): array
    {
        $params = [];
        $range = '';
        if ($month !== '') {
            $start = new DateTimeImmutable($month . '-01', new DateTimeZone('Asia/Ho_Chi_Minh'));
            $range = 'WHERE ce.starts_at >= :start AND ce.starts_at < :end';
            $params = [':start' => $start->format('c'), ':end' => $start->modify('+1 month')->format('c')];
        }
        $stmt = $this->conn->prepare('
            SELECT
                ca.member_id,
                SUM(CASE WHEN ca.status = \'present\' THEN 1 ELSE 0 END) AS present,
                SUM(CASE WHEN ca.status = \'excused\' THEN 1 ELSE 0 END) AS excused,
                SUM(CASE WHEN ca.status = \'absent\'  THEN 1 ELSE 0 END) AS absent,
                COUNT(*) AS total
            FROM   public.choir_attendance ca
            JOIN   public.choir_events ce ON ce.id = ca.event_id AND ce.archived_at IS NULL
            ' . $range . '
            GROUP  BY ca.member_id
        ');
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $result = [];
        foreach ($rows as $row) {
            $result[$row['member_id']] = [
                'present' => (int) $row['present'],
                'excused' => (int) $row['excused'],
                'absent'  => (int) $row['absent'],
                'total'   => (int) $row['total'],
            ];
        }
        return $result;
    }

    // ──────────────────────────────────────────────
    // Ghi — idempotent batch save
    // ──────────────────────────────────────────────

    /**
     * Lưu batch điểm danh với idempotency key.
     *
     * @param string $eventId   UUID sự kiện
     * @param int    $version   attendance_version khi frontend đọc
     * @param string $requestId UUID do frontend sinh (idempotency key)
     * @param array  $rows      [{member_id, status, note}]
     * @param string $authorId  UUID tài khoản admin đang thực hiện
     * @return int  version mới sau khi lưu
     */
    public function saveBatch(
        string $eventId,
        int    $version,
        string $requestId,
        array  $rows,
        string $authorId
    ): int {
        // Validate cơ bản trước khi mở transaction
        if (count($rows) < 1 || count($rows) > 500) {
            throw new \InvalidArgumentException('Lưu từ 1 đến 500 hồ sơ điểm danh mỗi lần.');
        }

        $this->validateRows($rows);

        $payloadJson = json_encode($rows, JSON_UNESCAPED_UNICODE);

        $this->conn->beginTransaction();
        try {
            // 1. Lock event row + lấy version hiện tại
            $lockStmt = $this->conn->prepare(
                'SELECT attendance_version FROM public.choir_events
                 WHERE id = :eid AND archived_at IS NULL FOR UPDATE'
            );
            $lockStmt->execute([':eid' => $eventId]);
            $currentVersion = $lockStmt->fetchColumn();

            if ($currentVersion === false) {
                throw new \RuntimeException('Buổi phục vụ không tồn tại hoặc đã xóa.');
            }

            // 2. Kiểm tra idempotency
            $batchStmt = $this->conn->prepare(
                'SELECT event_id, author_id, payload = CAST(:payload AS jsonb) AS same_payload, base_version, result_version
                 FROM choir_private.attendance_batches
                 WHERE request_id = :rid'
            );
            $batchStmt->execute([':rid' => $requestId, ':payload' => $payloadJson]);
            $existing = $batchStmt->fetch();

            if ($existing) {
                // Nếu cùng author + event + payload + base_version → safe retry
                if (
                    $existing['event_id']    === $eventId &&
                    $existing['author_id']   === $authorId &&
                    $existing['same_payload'] &&
                    (int) $existing['base_version'] === $version
                ) {
                    $this->conn->rollBack();
                    return (int) $existing['result_version'];
                }
                throw new \RuntimeException('Mã lưu đã được dùng cho nội dung khác.');
            }

            // 3. Kiểm tra version conflict
            if ((int) $currentVersion !== $version) {
                throw new \RuntimeException(
                    'Điểm danh đã thay đổi trên thiết bị khác. Hãy tải lại danh sách.'
                );
            }

            // 4. Upsert từng hàng
            $upsert = $this->conn->prepare('
                INSERT INTO public.choir_attendance
                    (event_id, member_id, status, note, recorded_by, updated_at)
                VALUES
                    (:eid, :mid, :status, :note, :author, NOW())
                ON CONFLICT (event_id, member_id) DO UPDATE
                    SET status      = EXCLUDED.status,
                        note        = EXCLUDED.note,
                        recorded_by = EXCLUDED.recorded_by,
                        updated_at  = EXCLUDED.updated_at
            ');

            foreach ($rows as $row) {
                $upsert->execute([
                    ':eid'    => $eventId,
                    ':mid'    => $row['member_id'],
                    ':status' => $row['status'],
                    ':note'   => $row['note'] ?? '',
                    ':author' => $authorId,
                ]);
            }

            // 5. Tăng attendance_version
            $newVersion = (int) $currentVersion + 1;
            $this->conn->prepare(
                'UPDATE public.choir_events SET attendance_version = :v WHERE id = :eid'
            )->execute([':v' => $newVersion, ':eid' => $eventId]);

            // 6. Ghi idempotency record
            $this->conn->prepare('
                INSERT INTO choir_private.attendance_batches
                    (request_id, event_id, author_id, payload, base_version, result_version)
                VALUES (:rid, :eid, :aid, :payload, :base, :result)
            ')->execute([
                ':rid'     => $requestId,
                ':eid'     => $eventId,
                ':aid'     => $authorId,
                ':payload' => $payloadJson,
                ':base'    => $version,
                ':result'  => $newVersion,
            ]);

            $this->conn->commit();
            return $newVersion;

        } catch (\Throwable $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    // ──────────────────────────────────────────────
    // Validation
    // ──────────────────────────────────────────────

    private function validateRows(array $rows): void
    {
        $seen = [];
        foreach ($rows as $i => $row) {
            $memberId = $row['member_id'] ?? '';
            if (!preg_match('/^[0-9a-f-]{36}$/i', $memberId)) {
                throw new \InvalidArgumentException("Hàng " . ($i + 1) . ": member_id không hợp lệ.");
            }
            if (isset($seen[$memberId])) {
                throw new \InvalidArgumentException("Hồ sơ điểm danh bị trùng: {$memberId}.");
            }
            $seen[$memberId] = true;

            $status = $row['status'] ?? '';
            if (!in_array($status, self::VALID_STATUSES, true)) {
                throw new \InvalidArgumentException(
                    "Hàng " . ($i + 1) . ": trạng thái '{$status}' không hợp lệ."
                );
            }

            $note = $row['note'] ?? '';
            if (mb_strlen($note) > 1000) {
                throw new \InvalidArgumentException(
                    "Hàng " . ($i + 1) . ": ghi chú vượt quá 1000 ký tự."
                );
            }
        }
    }
}
