<?php

require_once __DIR__ . '/BaseModel.php';

/**
 * MemberModel — CRUD ca viên trên bảng public.choir_members.
 *
 * Schema (từ migrations):
 *   id, roster_no, saint_name, name, birth_date, phone, member_class,
 *   duty, roster_status, email, photo, notes, archived_at, voice_part
 *
 * Phân quyền: chỉ admin mới CRUD; authenticated user đọc được danh sách active.
 */
class MemberModel extends BaseModel
{
    // Các cột được phép đọc (tránh select *)
    private const SELECT_COLS = '
        id, roster_no, saint_name, name, birth_date, phone,
        member_class, duty, roster_status, email, photo, notes,
        archived_at, voice_part
    ';

    // Giá trị hợp lệ cho voice_part
    private const VOICE_PARTS = ['Soprano', 'Alto', 'Tenor', 'Bass', 'Chưa xếp'];

    // Giá trị hợp lệ cho roster_status
    private const ROSTER_STATUSES = ['Hoạt động', 'Tạm nghỉ', 'Nghỉ hẳn'];

    // ──────────────────────────────────────────────
    // Đọc
    // ──────────────────────────────────────────────

    /**
     * Lấy danh sách ca viên với filter + phân trang.
     *
     * @param bool   $archived     true → chỉ hồ sơ đã xóa mềm
     * @param string $voicePart    '' = tất cả bè
     * @param string $rosterStatus '' = tất cả trạng thái
     * @param string $memberClass  '' = tất cả lớp
     * @param string $search       tìm theo tên / phone / duty
     * @param int    $page
     * @param int    $limit
     */
    public function list(
        bool   $archived = false,
        string $voicePart = '',
        string $rosterStatus = '',
        string $memberClass = '',
        string $search = '',
        int    $page = 1,
        int    $limit = 50
    ): array {
        $where  = [];
        $params = [];

        $where[]    = $archived ? 'archived_at IS NOT NULL' : 'archived_at IS NULL';

        if ($voicePart) {
            $where[]             = 'voice_part = :voice_part';
            $params[':voice_part'] = $voicePart;
        }

        if ($rosterStatus) {
            $where[]               = 'roster_status = :roster_status';
            $params[':roster_status'] = $rosterStatus;
        }

        if ($memberClass) {
            $where[]              = 'member_class = :member_class';
            $params[':member_class'] = $memberClass;
        }

        if (trim($search) !== '') {
            // Translate both operands in PostgreSQL without requiring the unaccent extension.
            $letters = 'àáạảãâầấậẩẫăằắặẳẵèéẹẻẽêềếệểễìíịỉĩòóọỏõôồốộổỗơờớợởỡùúụủũưừứựửữỳýỵỷỹđ';
            $plain = str_repeat('a', 17) . str_repeat('e', 11) . 'iiiii'
                . str_repeat('o', 17) . str_repeat('u', 11) . 'yyyyyd';
            $letters .= mb_strtoupper($letters);
            $plain .= $plain;
            $where[] = "translate(concat_ws(' ', saint_name, name, phone, duty, email, member_class, roster_no),
                           '$letters', '$plain') ILIKE translate(:search, '$letters', '$plain')";
            $params[':search'] = '%' . trim($search) . '%';
        }

        $whereClause = implode(' AND ', $where);
        $sql = "SELECT " . self::SELECT_COLS . "
                FROM   public.choir_members
                WHERE  {$whereClause}
                ORDER  BY
                    CASE WHEN roster_no IS NULL THEN 1 ELSE 0 END,
                    roster_no,
                    name";

        return $this->paginate($sql, $params, $page, $limit);
    }

    /**
     * Lấy một hồ sơ theo id.
     */
    public function findById(string $id): ?array
    {
        $stmt = $this->conn->prepare(
            'SELECT ' . self::SELECT_COLS . '
             FROM   public.choir_members
             WHERE  id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Lấy danh sách ca viên active (không lọc) — dùng cho điểm danh.
     */
    public function listActive(): array
    {
        $stmt = $this->conn->prepare(
            'SELECT id, name, voice_part
             FROM   public.choir_members
             WHERE  archived_at IS NULL
             ORDER  BY name, id'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ──────────────────────────────────────────────
    // Ghi
    // ──────────────────────────────────────────────

    /**
     * Thêm ca viên mới.
     * @return string UUID mới
     */
    public function create(array $data): string
    {
        $validated = $this->validate($data);
        $id        = $this->newUuid();

        $stmt = $this->conn->prepare('
            INSERT INTO public.choir_members
                (id, roster_no, saint_name, name, birth_date, phone,
                 member_class, duty, roster_status, email, photo, notes, voice_part)
            VALUES
                (:id, :roster_no, :saint_name, :name, :birth_date, :phone,
                 :member_class, :duty, :roster_status, :email, :photo, :notes, :voice_part)
        ');

        $stmt->execute([
            ':id'            => $id,
            ':roster_no'     => $validated['roster_no'],
            ':saint_name'    => $validated['saint_name'],
            ':name'          => $validated['name'],
            ':birth_date'    => $validated['birth_date'],
            ':phone'         => $validated['phone'],
            ':member_class'  => $validated['member_class'],
            ':duty'          => $validated['duty'],
            ':roster_status' => $validated['roster_status'],
            ':email'         => $validated['email'],
            ':photo'         => $validated['photo'],
            ':notes'         => $validated['notes'],
            ':voice_part'    => $validated['voice_part'],
        ]);

        return $id;
    }

    /**
     * Cập nhật hồ sơ ca viên.
     * @return bool true nếu có hàng được cập nhật
     */
    public function update(string $id, array $data): bool
    {
        $validated = $this->validate($data);

        $stmt = $this->conn->prepare('
            UPDATE public.choir_members
            SET    roster_no     = :roster_no,
                   saint_name    = :saint_name,
                   name          = :name,
                   birth_date    = :birth_date,
                   phone         = :phone,
                   member_class  = :member_class,
                   duty          = :duty,
                   roster_status = :roster_status,
                   email         = :email,
                   photo         = :photo,
                   notes         = :notes,
                   voice_part    = :voice_part
            WHERE  id = :id AND archived_at IS NULL
        ');

        $stmt->execute([
            ':id'            => $id,
            ':roster_no'     => $validated['roster_no'],
            ':saint_name'    => $validated['saint_name'],
            ':name'          => $validated['name'],
            ':birth_date'    => $validated['birth_date'],
            ':phone'         => $validated['phone'],
            ':member_class'  => $validated['member_class'],
            ':duty'          => $validated['duty'],
            ':roster_status' => $validated['roster_status'],
            ':email'         => $validated['email'],
            ':photo'         => $validated['photo'],
            ':notes'         => $validated['notes'],
            ':voice_part'    => $validated['voice_part'],
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Xóa mềm / khôi phục / đổi trạng thái hàng loạt (tối đa 500).
     *
     * @param string[] $ids
     * @param string   $action  'archive' | 'restore' | 'status' | 'voice'
     * @param string   $status  Trạng thái hoặc bè hát mới
     * @return int Số hàng bị ảnh hưởng
     */
    public function manage(array $ids, string $action, string $status = ''): int
    {
        if (empty($ids) || count($ids) > 500) {
            throw new \InvalidArgumentException('Chọn từ 1 đến 500 hồ sơ mỗi lần.');
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        switch ($action) {
            case 'archive':
                $sql    = "UPDATE public.choir_members SET archived_at = NOW()
                           WHERE id IN ({$placeholders}) AND archived_at IS NULL";
                $params = $ids;
                break;

            case 'restore':
                $sql    = "UPDATE public.choir_members SET archived_at = NULL
                           WHERE id IN ({$placeholders}) AND archived_at IS NOT NULL";
                $params = $ids;
                break;

            case 'voice':
                if (!in_array($status, self::VOICE_PARTS, true)) {
                    throw new InvalidArgumentException('Bè hát không hợp lệ.');
                }
                $sql = "UPDATE public.choir_members SET voice_part = ?
                        WHERE id IN ({$placeholders}) AND archived_at IS NULL";
                $params = array_merge([$status], $ids);
                break;

            case 'status':
                if (!in_array($status, self::ROSTER_STATUSES, true)) {
                    throw new \InvalidArgumentException(
                        'Trạng thái ca viên không hợp lệ. Phải là: ' . implode(', ', self::ROSTER_STATUSES)
                    );
                }
                $sql    = "UPDATE public.choir_members SET roster_status = ?
                           WHERE id IN ({$placeholders}) AND archived_at IS NULL";
                $params = array_merge([$status], $ids);
                break;

            default:
                throw new \InvalidArgumentException('Thao tác không hợp lệ.');
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * Liên kết tài khoản Supabase với hồ sơ ca viên.
     * Ghi vào choir_private.member_accounts.
     *
     * @param string      $memberId UUID hồ sơ
     * @param string|null $userId   UUID tài khoản (null = gỡ liên kết)
     */
    public function linkAccount(string $memberId, ?string $userId): void
    {
        // Kiểm tra member tồn tại và chưa xóa
        $check = $this->conn->prepare(
            'SELECT 1 FROM public.choir_members WHERE id = :id AND archived_at IS NULL'
        );
        $check->execute([':id' => $memberId]);
        if (!$check->fetchColumn()) {
            throw new \RuntimeException('Hồ sơ không tồn tại hoặc đã xóa.');
        }

        if (!$userId) {
            $del = $this->conn->prepare('DELETE FROM choir_private.member_accounts WHERE member_id = :mid');
            $del->execute([':mid' => $memberId]);
            return;
        }

        // One atomic upsert keeps the prior account if a replacement is rejected.
        $ins = $this->conn->prepare(
            'INSERT INTO choir_private.member_accounts (member_id, user_id)
             VALUES (:mid, :uid)
             ON CONFLICT (member_id) DO UPDATE SET user_id = EXCLUDED.user_id'
        );
        try {
            $ins->execute([':mid' => $memberId, ':uid' => $userId]);
        } catch (PDOException $e) {
            throw new RuntimeException(match ($e->getCode()) {
                '23505' => 'Tài khoản đã liên kết với ca viên khác.',
                '23503', '22P02' => 'Không tìm thấy tài khoản. Vui lòng kiểm tra UUID.',
                default => 'Không thể lưu liên kết. Vui lòng thử lại.',
            }, 0, $e);
        }
    }

    /**
     * Lấy UUID tài khoản đã liên kết với hồ sơ.
     */
    public function getLinkedAccount(string $memberId): ?string
    {
        $stmt = $this->conn->prepare(
            'SELECT user_id FROM choir_private.member_accounts WHERE member_id = :mid'
        );
        $stmt->execute([':mid' => $memberId]);
        $row = $stmt->fetchColumn();
        return $row ?: null;
    }

    // ──────────────────────────────────────────────
    // Validation & helpers
    // ──────────────────────────────────────────────

    private function validate(array $data): array
    {
        $name = trim($data['name'] ?? '');
        if (!$name || mb_strlen($name) > 160) {
            throw new \InvalidArgumentException('Họ và tên không được để trống và tối đa 160 ký tự.');
        }

        $voicePart = trim($data['voice_part'] ?? 'Chưa xếp');
        if (!in_array($voicePart, self::VOICE_PARTS, true)) {
            $voicePart = 'Chưa xếp';
        }

        $rosterNo = isset($data['roster_no']) && $data['roster_no'] !== ''
            ? (int) $data['roster_no']
            : null;
        if ($rosterNo !== null && ($rosterNo < 1 || $rosterNo > 999999)) {
            throw new \InvalidArgumentException('STT phải từ 1 đến 999999.');
        }

        $birthDate = trim($data['birth_date'] ?? '');
        if ($birthDate !== '' && (
            !preg_match('/^([1-9]\d{3})(?:-(\d{2})-(\d{2}))?$/D', $birthDate, $parts)
            || (isset($parts[2]) && !checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1]))
        )) {
            throw new \InvalidArgumentException('Ngày sinh không hợp lệ. Nhập năm (VD: 1995) hoặc ngày đầy đủ (VD: 1995-08-15).');
        }

        $maxLengths = [
            'saint_name'    => 100,
            'phone'         => 160,
            'member_class'  => 60,
            'duty'          => 100,
            'roster_status' => 60,
            'email'         => 160,
            'photo'         => 2048,
            'notes'         => 5000,
        ];

        $result = ['name' => $name, 'roster_no' => $rosterNo, 'birth_date' => $birthDate, 'voice_part' => $voicePart];
        foreach ($maxLengths as $field => $max) {
            $value = trim($data[$field] ?? '');
            if (mb_strlen($value) > $max) {
                throw new \InvalidArgumentException("Trường {$field} vượt quá {$max} ký tự.");
            }
            $result[$field] = $value;
        }

        return $result;
    }

    private function newUuid(): string
    {
        $stmt = $this->conn->query('SELECT gen_random_uuid()');
        return $stmt->fetchColumn();
    }
}
