<?php

// Run with php tests/weekly-schedule.php. No database or credentials needed.
require_once __DIR__ . '/../src/app/models/WeeklySchedule.php';

function checkSchedule(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException($message);
}

$monday = WeeklySchedule::automaticSlots(new DateTimeImmutable('2026-12-27T17:00:00Z'));
checkSchedule(count($monday) === 28, 'Four full weeks expected at Monday midnight in Vietnam');
checkSchedule(count(array_unique(array_column($monday, 'id'))) === 28, 'Slot IDs must be unique');
checkSchedule($monday[27]['starts_at'] === '2027-01-23T19:30:00+07:00', 'Year rollover');
$thursday = WeeklySchedule::automaticSlots(new DateTimeImmutable('2026-12-31T23:59:00+07:00'));
checkSchedule(count($thursday) === 25, 'No earlier dates should be created');
checkSchedule($thursday[0]['starts_at'] === '2026-12-31T17:30:00+07:00', 'Late attendance for Mass');
checkSchedule($thursday[1]['starts_at'] === '2026-12-31T19:30:00+07:00', 'Thursday rehearsal');
checkSchedule($thursday === array_slice($monday, 3), 'Slots must be stable across syncs');
$sunday = WeeklySchedule::automaticSlots(new DateTimeImmutable('2027-01-03T10:00:00+07:00'));
checkSchedule(count($sunday) === 21, 'Sunday has no default session');
checkSchedule($sunday[0]['starts_at'] === '2027-01-04T17:30:00+07:00', 'Monday after Sunday');
echo "Weekly schedule checks passed.\n";
