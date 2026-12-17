<?php

require_once __DIR__ . '/../app/models/WeeklySchedule.php';

/**
 * One-time upgrade before the weekly job. Only merge a generated service
 * with an identical title, place and minute. Never guess between other events.
 */
function ensureEventSlots(PDO $db): int
{
    if ($db->query("SELECT to_regclass('public.choir_events_active_minute_uidx')")->fetchColumn()) {
        return 0;
    }

    $db->beginTransaction();
    try {
        $merged = upgradeEventSlots($db);
        $db->commit();
        return $merged;
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }
}

// Caller holds the transaction, including the index creation.
function upgradeEventSlots(PDO $db): int
{
    $db->exec("SET LOCAL lock_timeout = '10s'");
    $db->exec('LOCK TABLE public.choir_events, public.choir_attendance IN EXCLUSIVE MODE');
    $events = $db->query(<<<'SQL'
        SELECT * FROM public.choir_events
        WHERE archived_at IS NULL AND date_trunc('minute', starts_at) IN (
            SELECT date_trunc('minute', starts_at) FROM public.choir_events
            WHERE archived_at IS NULL GROUP BY 1 HAVING count(*) > 1
        )
        ORDER BY starts_at, id FOR UPDATE
    SQL)->fetchAll(PDO::FETCH_ASSOC);

    $groups = [];
    foreach ($events as $event) {
        $start = (new DateTimeImmutable($event['starts_at']))->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'));
        $groups[$start->format('Y-m-d H:i')][$event['id']] = $event;
    }

    if ($groups) {
        $db->exec(<<<'SQL'
            CREATE TABLE IF NOT EXISTS choir_private.event_merge_history (
                source_id uuid PRIMARY KEY, target_id uuid NOT NULL,
                original_events jsonb NOT NULL, original_attendance jsonb NOT NULL,
                merged_at timestamptz NOT NULL DEFAULT now()
            )
        SQL);
    }
    $merged = 0;
    foreach ($groups as $minute => $group) {
        $day = substr($minute, 0, 10);
        foreach (WeeklySchedule::slots(WeeklySchedule::monday($day)) as $slot) {
            $target = $group[$slot['id']] ?? null;
            if (!$target || $target['kind'] !== $slot['kind'] ||
                (new DateTimeImmutable($slot['starts_at']))->format('Y-m-d H:i') !== $minute) continue;
            foreach ($group as $source) {
                if ($target['id'] === $source['id']) continue;
                if (trim($target['title']) !== trim($source['title']) ||
                    trim($target['location']) !== trim($source['location'])) continue;
                $target = mergeEvent($db, $target, $source);
                $merged++;
            }
            break;
        }
    }

    // A remaining ambiguous pair fails the index build and rolls back the whole upgrade.
    $db->exec(<<<'SQL'
        CREATE UNIQUE INDEX IF NOT EXISTS choir_events_active_minute_uidx
        ON public.choir_events ((date_trunc('minute', starts_at AT TIME ZONE 'UTC')))
        WHERE archived_at IS NULL
    SQL);
    return $merged;
}

function mergeEvent(PDO $db, array $target, array $source): array
{
    $ids = ['source' => $source['id'], 'target' => $target['id']];
    $db->prepare(<<<'SQL'
        INSERT INTO choir_private.event_merge_history (source_id, target_id, original_events, original_attendance)
        SELECT s.id, t.id, jsonb_build_array(s, t),
               COALESCE((SELECT jsonb_agg(a) FROM public.choir_attendance a
                         WHERE a.event_id IN (s.id, t.id)), '[]'::jsonb)
        FROM public.choir_events s, public.choir_events t
        WHERE s.id = :source AND t.id = :target
    SQL)->execute($ids);

    // Keep original rows and batch receipts attached to the archived event.
    // For the same singer the latest saved status wins, including its author.
    $db->prepare(<<<'SQL'
        INSERT INTO public.choir_attendance AS current_row
            (event_id, member_id, status, note, recorded_by, updated_at)
        SELECT :target, member_id, status, note, recorded_by, updated_at
        FROM public.choir_attendance WHERE event_id = :source
        ON CONFLICT (event_id, member_id) DO UPDATE
        SET status = excluded.status, note = excluded.note,
            recorded_by = excluded.recorded_by, updated_at = excluded.updated_at
        WHERE excluded.updated_at > current_row.updated_at
    SQL)->execute($ids);

    $fields = ['notes', 'entrance', 'psalm', 'alleluia', 'offertory', 'communion', 'recessional'];
    $sets = [];
    $params = ['id' => $target['id']];
    foreach ($fields as $field) {
        $value = $source[$field];
        if (trim($value) !== '' && trim($target[$field]) !== trim($value)) {
            $separator = $field === 'notes' ? "\n" : ' / ';
            $target[$field] = trim($target[$field]) === '' ? $value : $target[$field] . $separator . $value;
            if (mb_strlen($target[$field]) > ($field === 'notes' ? 10000 : 500)) {
                throw new RuntimeException('Merged text exceeds the event form limit');
            }
        }
        $sets[] = "$field = :$field";
        $params[$field] = $target[$field];
    }
    $db->prepare('UPDATE public.choir_events SET attendance_version = attendance_version + 1, '
        . implode(', ', $sets) . ' WHERE id = :id')->execute($params);
    $db->prepare('UPDATE public.choir_events SET archived_at = now() WHERE id = ?')->execute([$source['id']]);
    return $target;
}
