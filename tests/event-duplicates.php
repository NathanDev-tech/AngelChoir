<?php
// Point DATABASE_URL at an empty local PostgreSQL database named angelchoir_test.
require_once __DIR__ . '/../src/config/env.php';
require_once __DIR__ . '/../src/app/models/EventModel.php';
require_once __DIR__ . '/../src/bin/ensure-event-slots.php';

$url = parse_url(env('DATABASE_URL', ''));
if (($url['host'] ?? '') !== '127.0.0.1' || ($url['path'] ?? '') !== '/angelchoir_test') {
    throw new RuntimeException('Use an empty local angelchoir_test database.');
}
function verify(bool $ok, string $case): void
{
    if (!$ok) throw new RuntimeException($case);
}

function expectDuplicate(PDO $db, callable $write): void
{
    $db->exec('SAVEPOINT duplicate_write');
    try {
        $write();
        throw new RuntimeException('Expected a conflict');
    } catch (InvalidArgumentException $e) {
        verify($e->getPrevious()?->getCode() === '23505', 'Unique index must reject the write');
        $db->exec('ROLLBACK TO SAVEPOINT duplicate_write');
    }
}

$db = Database::getInstance()->getConnection();
verify(!$db->query("SELECT to_regclass('public.choir_events')")->fetchColumn(), 'Use an empty database');
$db->beginTransaction();
try {
    foreach (glob(__DIR__ . '/../database/migrations/00[1-5]*.sql') as $file) {
        $db->exec(file_get_contents($file));
    }
    $model = new EventModel();
    $week = WeeklySchedule::monday('2099-01-01');
    $day = $week->modify('+3 days')->format('Y-m-d');
    $slots = WeeklySchedule::slots($week);
    $mass = $slots['liturgy-' . $day];
    $practice = $slots['rehearsal-' . $day];
    $target = $mass['id'];
    $wrong = array_replace($mass, ['kind' => 'rehearsal', 'entrance' => 'B', 'psalm' => 'C']);
    $source = $model->create($wrong);
    verify($model->availableSlots([$mass, $practice]) === [1 => $practice], 'Keep the later rehearsal');
    verify($model->insertSlots([$mass, $practice]) === 1, 'Only add rehearsal');
    $month = substr($day, 0, 7);
    $preview = $model->list(month: $month, includeWeekly: true)['data'];
    verify(!in_array($target, array_column($preview, 'id')), 'No projected duplicate');
    $db->prepare("INSERT INTO public.choir_events (id, kind, title, starts_at, location, entrance)
                  VALUES (?, 'liturgy', ?, ?, ?, 'A')")->execute([$target, $mass['title'], $mass['starts_at'], $mass['location']]);
    [$a, $b, $c] = $db->query("INSERT INTO public.choir_members(name) VALUES ('A'),('B'),('C') RETURNING id")
        ->fetchAll(PDO::FETCH_COLUMN);
    $db->exec("INSERT INTO public.choir_attendance(event_id, member_id, status, note, updated_at) VALUES
        ('$target', '$a', 'present', '', now()),
        ('$target', '$b', 'absent', 'old', now() - interval '1 hour'),
        ('$source', '$b', 'excused', 'new', now()),
        ('$source', '$c', 'present', 'sang', now())");

    // Unrelated events must abort the upgrade instead of being silently merged.
    $db->exec('SAVEPOINT ambiguous');
    $model->create(array_replace($mass, ['title' => 'Other event']));
    try {
        upgradeEventSlots($db);
        throw new RuntimeException('Ambiguous events should block the upgrade');
    } catch (PDOException $e) {
        verify($e->getCode() === '23505', 'Ambiguous events must fail the unique index');
        $db->exec('ROLLBACK TO SAVEPOINT ambiguous');
    }
    verify(!$model->findById($source)['archived_at'], 'Roll back partial merges');
    verify(upgradeEventSlots($db) === 1 && ensureEventSlots($db) === 0, 'Merge once');
    $event = $model->findById($target);
    verify($event['entrance'] === 'A / B' && $event['psalm'] === 'C', 'Keep both song plans');
    verify($event['attendance_version'] === 1, 'Invalidate stale attendance edits');
    verify((bool)$model->findById($source)['archived_at'], 'Keep the original event in archive');
    verify(count($model->forWeek($week)) === 2, 'Only two visible sessions on Thursday');
    $rows = $db->query("SELECT member_id, status FROM public.choir_attendance WHERE event_id = '$target'")
        ->fetchAll(PDO::FETCH_KEY_PAIR);
    verify(count($rows) === 3 && $rows[$b] === 'excused', 'Combine attendance and prefer latest status');
    verify($db->query('SELECT jsonb_array_length(original_attendance) FROM choir_private.event_merge_history')
        ->fetchColumn() === 4, 'Back up all original entries');
    $wrong['starts_at'] = "$day 10:30:59+00";
    expectDuplicate($db, fn() => $model->create($wrong));
    expectDuplicate($db, fn() => $model->update($practice['id'], $wrong));
    expectDuplicate($db, fn() => $model->archive($source, false));
    $model->archive($practice['id'], true);
    verify($model->insertSlots([$mass, $practice]) === 0, 'Do not recreate cancelled sessions');
    echo "Event duplicate checks passed.\n";
} finally {
    $db->rollBack();
}
