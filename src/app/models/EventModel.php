<?php

require_once __DIR__ . '/BaseModel.php';
require_once __DIR__ . '/WeeklySchedule.php';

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
    // Share the same exclusions for public previews and persisted events.
    // Include archived events so cancelling a service is permanent.
    private const MISSING_SLOTS = <<<'SQL'
        FROM jsonb_to_recordset(CAST(:slots AS jsonb)) AS s(
            id uuid, kind text, title text, starts_at timestamptz, other_start timestamptz, location text,
            entrance text, psalm text, alleluia text, offertory text, communion text, recessional text
        )
        WHERE NOT EXISTS (
            SELECT 1 FROM public.choir_events stored
            WHERE stored.id = s.id
               OR date_trunc('minute', stored.starts_at) = s.starts_at
               OR (
                stored.kind = s.kind
                AND date_trunc('minute', stored.starts_at) IS DISTINCT FROM s.other_start
                AND stored.starts_at >= date_trunc('day', s.starts_at, 'Asia/Ho_Chi_Minh')
                AND stored.starts_at < date_trunc('day', s.starts_at, 'Asia/Ho_Chi_Minh') + interval '24 hours'
            )
        )
    SQL;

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
        int    $limit = 100,
        bool   $includeWeekly = false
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
        } elseif ($period === 'today') {
            $today = new DateTimeImmutable('today', new DateTimeZone('Asia/Ho_Chi_Minh'));
            $where[] = 'starts_at >= :today AND starts_at < :tomorrow';
            $params[':today'] = $today->format('c');
            $params[':tomorrow'] = $today->modify('+1 day')->format('c');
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
        $order = in_array($period, ['upcoming', 'today'], true) ? 'ASC' : 'DESC';
        $sql = "SELECT " . self::SELECT_COLS . "
                FROM   public.choir_events
                WHERE  {$whereClause}";

        if ($includeWeekly && !$archived && ($month || $period !== 'past')) {
            $slots = WeeklySchedule::upcoming($month, $kind);
            if ($slots) {
                // Keep projected dates out of the attendance tables. A dated event (even
                // an archived one) overrides the template for that day and kind.
                $params[':slots'] = json_encode($slots, JSON_THROW_ON_ERROR);
                $sql = "SELECT e.id::text, e.kind, e.title, e.starts_at, e.location, e.notes,
                               e.entrance, e.psalm, e.alleluia, e.offertory, e.communion, e.recessional,
                               false AS recurring
                        FROM ({$sql}) e
                        UNION ALL
                        SELECT s.id::text, s.kind, s.title, s.starts_at, s.location, '',
                               '', '', '', '', '', '', true AS recurring
                        " . self::MISSING_SLOTS;
            }
        }
        $sql .= " ORDER BY starts_at {$order}, id";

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

    public function forWeek(DateTimeImmutable $monday): array
    {
        $stmt = $this->conn->prepare(
            'SELECT ' . self::SELECT_COLS . ' FROM public.choir_events e
             WHERE starts_at >= :start AND starts_at < :end
               AND (archived_at IS NULL OR NOT EXISTS (
                   SELECT 1 FROM public.choir_events live
                   WHERE live.archived_at IS NULL
                     AND date_trunc(\'minute\', live.starts_at) = date_trunc(\'minute\', e.starts_at)
               ))
             ORDER BY starts_at, id'
        );
        $stmt->execute([':start' => $monday->format('c'), ':end' => $monday->modify('+7 days')->format('c')]);
        return $stmt->fetchAll();
    }

    public function availableSlots(array $slots): array
    {
        $stmt = $this->conn->prepare('SELECT s.id ' . self::MISSING_SLOTS);
        $stmt->execute([':slots' => json_encode(array_values($slots), JSON_THROW_ON_ERROR)]);
        $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
        return array_filter($slots, fn($slot) => in_array($slot['id'], $ids, true));
    }

    public function syncWeeklySchedule(): int
    {
        return $this->insertSlots(WeeklySchedule::automaticSlots(new DateTimeImmutable()));
    }

    /** A single atomic statement, including when two web instances start together. */
    public function insertSlots(array $slots): int
    {
        if (!$slots) return 0;
        $stmt = $this->conn->prepare(
            "INSERT INTO public.choir_events (id, kind, title, starts_at, location,
                     entrance, psalm, alleluia, offertory, communion, recessional)
             SELECT s.id, s.kind, s.title, s.starts_at, s.location,
                    coalesce(s.entrance, ''), coalesce(s.psalm, ''), coalesce(s.alleluia, ''),
                    coalesce(s.offertory, ''), coalesce(s.communion, ''), coalesce(s.recessional, '') "
            . self::MISSING_SLOTS . ' ON CONFLICT DO NOTHING'
        );
        $stmt->execute([':slots' => json_encode(array_values($slots), JSON_THROW_ON_ERROR)]);
        return $stmt->rowCount();
    }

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
        $this->saveEvent($stmt, $params);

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
        $this->saveEvent($stmt, $params);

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
        $this->saveEvent($stmt, [':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    // ──────────────────────────────────────────────
    // Validation
    // ──────────────────────────────────────────────

    private function saveEvent(PDOStatement $stmt, array $params): void
    {
        try {
            $stmt->execute($params);
        } catch (PDOException $error) {
            if ($error->getCode() !== '23505') throw $error;
            throw new InvalidArgumentException(
                'Đã có lịch vào giờ này. Vui lòng mở buổi đã có hoặc chọn giờ khác.', 0, $error
            );
        }
    }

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
