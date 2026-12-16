<?php

if (PHP_SAPI !== 'cli') exit(1);

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../app/models/EventModel.php';

try {
    $count = (new EventModel())->syncWeeklySchedule();
    echo "[schedule] Added {$count} sessions.\n";
} catch (Throwable $error) {
    error_log('[schedule] Sync failed, code ' . $error->getCode());
    exit(1);
}
