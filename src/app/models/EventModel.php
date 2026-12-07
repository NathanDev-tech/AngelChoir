<?php

require_once __DIR__ . '/BaseModel.php';

/**
 * EventModel — CRUD lịch tập + lịch phụng vụ trên bảng public.choir_events.
 *
 * Schema (từ migrations):
 *   id, kind('rehearsal'|'liturgy'), title, starts_at, location, notes,
 *   entrance, psalm, alleluia, offertory, communion, recessional,
 *   archived_at, attendance_version
 */
class EventModel extends BaseModel
{
    private const KINDS = ['rehearsal', 'liturgy'];

    private const SONG_FIELDS = [
        'entrance', 'psalm', 'alleluia', 'offertory', 'communion', 'recessional',
    ];

    private const SELECT_COLS = '
        id, kind, title, starts_at, location, notes,
        entrance, psalm, alleluia, offertory, communion, recessional,
        archived_at, attendance_version
    ';

    // ──────────────────────────────────────────────
    // Đọc
    // ──────────────────────────────────────────────

    /**
     * Lấy danh sách sự kiện theo kind, khoảng thời gian, trạng thái.
     *
     * @param string $kind      '' = tất cả, 'rehearsal' | 'liturgy'
     * @param string $period    'upcoming' | 'past' | 'all'
     * @param string $month     'YYYY-MM' — lọc theo tháng (ghi đè period nếu có)
     * @param bool   $archived  true → chỉ lịch đã xóa
     */
    public function list(
        string $kind = '',
        string $period = 'upcoming',
        string $month = '',
        bool   $archived = false,
        int    $page = 1,
        int    $limit = 100
    ): array {
        $where  = [];
        $params = [];

        $where[] = $archived ? 'archived_at IS NOT NULL' : 'archived_at IS NULL';

        if ($kind && in_array($kind, self::KINDS, true)) {
            $where[]      = 'kind = :kind';
            $params[':kind'] = $kind;
        }

        if ($month && preg_match('/^\d{4}-\d{2}$/', $month)) {
            // Lọc toàn bộ tháng (theo giờ Việt Nam UTC+7)
            $start = $month . '-01T00:00:00+07:00';
            // Tính tháng kế tiếp
            [$y, $m]  = explode('-', $month);
            $nextMonth = $m == 12
                ? ($y + 1) . '-01'
                : $y . '-' . str_pad((int)$m + 1, 2, '0', STR_PAD_LEFT);
            $end = $nextMonth . '-01T00:00:00+07:00';

            $where[]        = 'starts_at >= :month_start';
            $where[]        = 'starts_at < :month_end';
            $params[':month_start'] = $start;
            $params[':month_end']   = $end;
        } elseif (!$archived) {
            $now = (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d\TH:i:s\Z');
            if ($period === 'upcoming') {
                $where[]       = 'starts_at >= :now';
                $params[':now'] = $now;
            } elseif ($period === 'past') {
                $where[]       = 'starts_at < :now';
                $params[':now'] = $now;
            }
        }

        $whereClause = implode(' AND ', $where);
        $order = ($period === 'upcoming') ? 'ASC' : 'DESC';
        $sql = "SELECT " . self::SELECT_COLS . "
                FROM   public.choir_events
                WHERE  {$whereClause}
                ORDER  BY starts_at {$order}, id";

        return $this->paginate($sql, $params, $page, $limit);
    }

    /**
     * Lấy 5 sự kiện sắp tới (không phân trang) — dùng cho Home screen.
     */
    public function upcoming(int $limit = 5): array
    {
        $now  = (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d\TH:i:s\Z');
        $stmt = $this->conn->prepare(
            'SELECT ' . self::SELECT_COLS . '
             FROM   public.choir_events
             WHERE  archived_at IS NULL AND starts_at >= :now
             ORDER  BY starts_at, id
             LIMIT  :lim'
        );
        $stmt->bindValue(':now', $now);
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById(string $id): ?array
    {
        $stmt = $this->conn->prepare(
            'SELECT ' . self::SELECT_COLS . '
             FROM   public.choir_events
             WHERE  id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // ──────────────────────────────────────────────
    // Ghi
    // ──────────────────────────────────────────────

    public function create(array $data): string
    {
        $v  = $this->validate($data);
        $id = $this->newUuid();

        $fields = ['id', 'kind', 'title', 'starts_at', 'location', 'notes', ...self::SONG_FIELDS];
        $cols   = implode(', ', $fields);
        $phs    = implode(', ', array_map(fn($f) => ":{$f}", $fields));

        $stmt = $this->conn->prepare(
            "INSERT INTO public.choir_events ({$cols}) VALUES ({$phs})"
        );

        $params = [':id' => $id];
        foreach ($fields as $f) {
            if ($f !== 'id') $params[":{$f}"] = $v[$f] ?? '';
        }
        $stmt->execute($params);

        return $id;
    }

    public function update(string $id, array $data): bool
    {
        $v = $this->validate($data);

        $fields = ['kind', 'title', 'starts_at', 'location', 'notes', ...self::SONG_FIELDS];
        $sets   = implode(', ', array_map(fn($f) => "{$f} = :{$f}", $fields));

        $stmt = $this->conn->prepare(
            "UPDATE public.choir_events
             SET    {$sets}
             WHERE  id = :id AND archived_at IS NULL"
        );

        $params = [':id' => $id];
        foreach ($fields as $f) {
            $params[":{$f}"] = $v[$f] ?? '';
        }
        $stmt->execute($params);

        return $stmt->rowCount() > 0;
    }

    /**
     * Xóa mềm hoặc khôi phục một sự kiện.
     */
    public function archive(string $id, bool $archive): bool
    {
        $stmt = $archive
            ? $this->conn->prepare(
                'UPDATE public.choir_events SET archived_at = NOW()
                 WHERE id = :id AND archived_at IS NULL'
              )
            : $this->conn->prepare(
                'UPDATE public.choir_events SET archived_at = NULL
                 WHERE id = :id AND archived_at IS NOT NULL'
              );
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    // ──────────────────────────────────────────────
    // Validation
    // ──────────────────────────────────────────────

    private function validate(array $data): array
    {
        $kind = trim($data['kind'] ?? '');
        if (!in_array($kind, self::KINDS, true)) {
            throw new \InvalidArgumentException(
                'Loại lịch không hợp lệ. Phải là rehearsal hoặc liturgy.'
            );
        }

        $title = trim($data['title'] ?? '');
        if (!$title || mb_strlen($title) > 160) {
            throw new \InvalidArgumentException('Tiêu đề không được để trống và tối đa 160 ký tự.');
        }

        $startsAt = trim($data['starts_at'] ?? '');
        if (!$startsAt || strtotime($startsAt) === false) {
            throw new \InvalidArgumentException('Thời gian bắt đầu không hợp lệ. Dùng định dạng ISO 8601.');
        }

        $result = [
            'kind'     => $kind,
            'title'    => $title,
            'starts_at'=> $startsAt,
            'location' => mb_substr(trim($data['location'] ?? ''), 0, 500),
            'notes'    => mb_substr(trim($data['notes'] ?? ''), 0, 10000),
        ];

        foreach (self::SONG_FIELDS as $field) {
            $result[$field] = mb_substr(trim($data[$field] ?? ''), 0, 500);
        }

        return $result;
    }

    private function newUuid(): string
    {
        return $this->conn->query('SELECT gen_random_uuid()')->fetchColumn();
    }
}
