<?php
$vnDays = WeeklySchedule::DAYS;
$zone = new DateTimeZone('Asia/Ho_Chi_Minh');
$today = new DateTimeImmutable('today', $zone);
$firstDay = $calendar ? new DateTimeImmutable($month . '-01', $zone) : null;
$scheduleUrl = static function (array $changes) use ($kind, $month, $period, $calendar): string {
    $params = array_replace([
        'kind' => $kind, 'month' => $month, 'period' => $period,
        'view' => $calendar ? 'calendar' : '',
    ], $changes);
    return '/lich?' . htmlspecialchars(http_build_query(array_filter($params)));
};
?>
<div class="schedule-wrap">
  <h1>Lịch sinh hoạt</h1>
  <section class="weekly-summary" aria-label="Lịch cố định hằng tuần theo giờ Việt Nam">
    <?php foreach (WeeklySchedule::TIMES as $type => $rule): ?>
      <a href="/lich?kind=<?= $type ?>">
        <strong><?= $type === 'liturgy' ? 'Hát lễ' : $rule['title'] ?> <?= $rule['time'] ?></strong> · <?= WeeklySchedule::label($type) ?>
      </a>
    <?php endforeach; ?>
  </section>
  <!-- Filter & Mode Bar -->
  <form method="GET" class="filter-card">
    <div class="filter-row">
      <div class="kind-pills" role="group" aria-label="Lọc theo loại lịch">
        <a href="<?= $scheduleUrl(['kind' => '']) ?>" class="kind-pill <?=$kind===''?'active':''?>">Tất cả</a>
        <a href="<?= $scheduleUrl(['kind' => 'liturgy']) ?>" class="kind-pill <?=$kind==='liturgy'?'active':''?>"><i data-lucide="church"></i> Phụng vụ</a>
        <a href="<?= $scheduleUrl(['kind' => 'rehearsal']) ?>" class="kind-pill <?=$kind==='rehearsal'?'active':''?>"><i data-lucide="music"></i> Tập hát</a>
      </div>

      <nav class="view-switch" aria-label="Chế độ hiển thị lịch">
        <a href="<?= $scheduleUrl(['view' => '']) ?>" class="view-btn <?= !$calendar ? 'active' : '' ?>"><i data-lucide="list"></i> Danh sách</a>
        <a href="<?= $scheduleUrl(['view' => 'calendar']) ?>" class="view-btn <?= $calendar ? 'active' : '' ?>"><i data-lucide="calendar"></i> Lịch tháng</a>
      </nav>
    </div>

    <div class="filter-row">
      <div class="filter-controls">
        <input type="hidden" name="kind" value="<?= htmlspecialchars($kind) ?>"/>
        <?php if ($calendar): ?>
          <input type="hidden" name="view" value="calendar"/>
          <?php if ($month !== $today->format('Y-m')): ?>
            <a href="<?= $scheduleUrl(['month' => $today->format('Y-m')]) ?>" class="btn btn-outline btn-sm">Tháng này</a>
          <?php endif; ?>
        <?php else: ?>
          <select name="period" class="form-control" onchange="this.form.elements.month.value=''; this.form.submit()" aria-label="Khoảng thời gian">
            <?php if ($month): ?><option disabled selected>Theo tháng</option><?php endif; ?>
            <option value="upcoming" <?= !$month && $period==='upcoming'?'selected':'' ?>>Sắp tới</option>
            <option value="all" <?= !$month && $period==='all'?'selected':'' ?>>Tất cả thời gian</option>
            <option value="past" <?= !$month && $period==='past'?'selected':'' ?>>Đã qua</option>
          </select>
        <?php endif; ?>
        <input type="month" name="month" class="form-control" value="<?= htmlspecialchars($month) ?>" aria-label="Lọc theo tháng năm"/>
        <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="filter"></i> Lọc</button>
        <?php if ($kind || (!$calendar && ($period !== 'upcoming' || $month))): ?>
          <a href="<?= $calendar ? '/lich?view=calendar' : '/lich' ?>" class="btn btn-outline btn-sm">Đặt lại</a>
        <?php endif; ?>
      </div>

    </div>
  </form>

  <?php
  $eventsJson = [];
  $byDay = [];
  $songFields = ['entrance','psalm','alleluia','offertory','communion','recessional'];
  $songLabels = ['Nhập Lễ','Đáp Ca','Tung Hô Tin Mừng','Dâng Lễ','Hiệp Lễ','Kết Lễ'];
  foreach ($events as $ev) {
    $dt = (new DateTimeImmutable($ev['starts_at'], $zone))->setTimezone($zone);
    $vnDay = $vnDays[(int)$dt->format('w')];
    $isLiturgy = $ev['kind'] === 'liturgy';
    $songs = [];
    foreach ($songFields as $i => $k) { $songs[$songLabels[$i]] = $ev[$k] ?? ''; }
    $byDay[(int)$dt->format('j')][] = count($eventsJson);
    $eventsJson[] = [
      'utc' => $dt->setTimezone(new DateTimeZone('UTC'))->format('Ymd\THis\Z'),
      'id'         => $ev['id'],
      'time_short' => $dt->format('H:i'),
      'title'      => $ev['title'],
      'kind'       => $ev['kind'],
      'kind_label' => ($isLiturgy ? 'Phụng vụ' : 'Tập hát') . (!empty($ev['recurring']) ? ' · Định kỳ' : ''),
      'time'       => $vnDay . ', ' . $dt->format('d/m/Y · H:i'),
      'location'   => $ev['location'] ?? '',
      'notes'      => $ev['notes'] ?? '',
      'is_liturgy' => $isLiturgy,
      'songs'      => $songs,
    ];
  }
  ?>

  <?php if (empty($db_connected)): ?>
    <p class="alert alert-warning" role="status">Chưa tải được đầy đủ lịch. <a href="<?= $scheduleUrl([]) ?>">Thử lại</a></p>
  <?php endif; ?>
  <?php if (!$calendar): ?>
  <div id="listViewPanel">
    <?php if (empty($events) && !empty($db_connected)): ?>
      <div class="empty-state">
        <div class="empty-icon"><i data-lucide="calendar-x"></i></div>
        <h4>Chưa có lịch trong khoảng thời gian này</h4>
        <p>Thử chọn "Tất cả thời gian" hoặc nhấn Đặt lại bộ lọc để xem các lịch khác.</p>
        <div style="display:flex;gap:.6rem;margin-top:1rem;flex-wrap:wrap;justify-content:center">
          <a href="/lich?period=all" class="btn btn-primary btn-sm">Xem tất cả lịch</a>
          <a href="/lich" class="btn btn-outline btn-sm">Đặt lại bộ lọc</a>
        </div>
      </div>
    <?php else: ?>
      <?php foreach ($events as $idx => $ev):
        $dt        = (new DateTimeImmutable($ev['starts_at'], $zone))->setTimezone($zone);
        $vnDay     = $vnDays[(int)$dt->format('w')];
        $isLiturgy = $ev['kind'] === 'liturgy';
        $songCount = count(array_filter(array_map(fn($k) => $ev[$k] ?? '', $songFields)));
      ?>
        <article class="event-card <?= $isLiturgy ? 'is-liturgy' : 'is-rehearsal' ?>">
          <div class="event-card-top">
            <time class="ev-cal" datetime="<?= $dt->format('c') ?>">
              <span class="d"><?= $dt->format('d') ?></span>Th. <?= $dt->format('n') ?>
            </time>
            <div class="ev-main">
              <div style="display:flex;gap:.45rem;align-items:center;flex-wrap:wrap">
                <span class="badge <?= $isLiturgy ? 'badge-navy' : 'badge-green' ?>"><?= $isLiturgy ? 'Phụng vụ' : 'Tập hát' ?></span>
                <?php if (!empty($ev['recurring'])): ?><span class="badge badge-gold">Định kỳ</span><?php endif; ?>
                <span class="text-sm text-muted"><?= $vnDay ?></span>
              </div>
              <h3><?= htmlspecialchars($ev['title']) ?></h3>
              <div class="ev-meta">
                <span><i data-lucide="clock"></i> <?= $dt->format('H:i') ?> · <?= $dt->format('d/m/Y') ?></span>
                <?php if ($ev['location']): ?><span><i data-lucide="map-pin"></i> <?= htmlspecialchars($ev['location']) ?></span><?php endif; ?>
                <?php if ($isLiturgy && empty($ev['recurring'])): ?><span><i data-lucide="list-music"></i> <?= $songCount ?>/6 bài hát</span><?php endif; ?>
              </div>
            </div>
            <button type="button" class="btn btn-outline btn-sm" onclick="openScheduleDetail(<?= $idx ?>)">
              <i data-lucide="eye"></i> Chi tiết
            </button>
          </div>
        </article>
      <?php endforeach; ?>

      <?php if ($paging['pages'] > 1): ?>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:1.75rem;flex-wrap:wrap;gap:1rem">
          <span class="text-sm text-muted">Hiển thị <?= count($events) ?> / <?= $paging['total'] ?> lịch</span>
          <div class="pagination">
            <?php for ($p = 1; $p <= $paging['pages']; $p++): ?>
              <a href="?page=<?= $p ?>&kind=<?= urlencode($kind) ?>&period=<?= urlencode($period) ?>&month=<?= urlencode($month ?? '') ?>"
                 class="page-btn <?= $p === $paging['page'] ? 'active' : '' ?>"><?= $p ?></a>
            <?php endfor; ?>
          </div>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>

  <?php else: ?>
    <div class="cal-shell">
      <div class="cal-toolbar">
        <a class="btn btn-outline btn-xs" aria-label="Tháng trước" href="<?= $scheduleUrl(['month' => $firstDay->modify('-1 month')->format('Y-m')]) ?>"><i data-lucide="chevron-left"></i><span>Tháng trước</span></a>
        <h2>Tháng <?= $firstDay->format('n / Y') ?></h2>
        <a class="btn btn-outline btn-xs" aria-label="Tháng sau" href="<?= $scheduleUrl(['month' => $firstDay->modify('+1 month')->format('Y-m')]) ?>"><span>Tháng sau</span><i data-lucide="chevron-right"></i></a>
      </div>
      <div class="cal-grid">
        <?php foreach (['CN','T2','T3','T4','T5','T6','T7'] as $name): ?>
          <div class="cal-dow"><?= $name ?></div>
        <?php endforeach; ?>
        <?php for ($i = 0; $i < (int)$firstDay->format('w'); $i++): ?>
          <div class="cal-cell muted"></div>
        <?php endfor; ?>
        <?php for ($day = 1; $day <= (int)$firstDay->format('t'); $day++): ?>
          <div class="cal-cell <?= $today->format('Y-m-j') === $month . '-' . $day ? 'today' : '' ?>">
            <span class="cal-num"><?= $day ?></span>
            <?php foreach ($byDay[$day] ?? [] as $idx):
              $item = $eventsJson[$idx];
              $label = htmlspecialchars($item['title'] . ' · ' . $item['kind_label'] . ' · ' . $item['time']);
            ?>
              <button type="button" class="cal-ev-chip <?= $item['is_liturgy'] ? '' : 'rehearsal' ?>"
                      aria-label="<?= $label ?>" title="<?= $label ?>" onclick="openScheduleDetail(<?= $idx ?>)">
                <?= $item['time_short'] ?><span> <?= htmlspecialchars($item['title']) ?></span>
              </button>
            <?php endforeach; ?>
          </div>
        <?php endfor; ?>
      </div>
      <?php if (!$events && !empty($db_connected)): ?>
        <p class="p-4 text-sm text-muted">Chưa có lịch phù hợp trong tháng này.</p>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>

<!-- Event Detail Modal -->
<dialog id="schedModal" class="modal-overlay" aria-labelledby="smTitle" onclick="if(event.target===this)closeSchedModal()">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title" id="smTitle">Chi tiết lịch</div>
      <button type="button" class="modal-close" onclick="closeSchedModal()" aria-label="Đóng"><i data-lucide="x" style="width:16px;height:16px"></i></button>
    </div>
    <div class="modal-body" id="smBody"></div>
    <div class="modal-footer">
      <button type="button" class="btn btn-primary btn-sm" id="saveEvent"><i data-lucide="calendar-plus"></i> Lưu lịch (.ics)</button>
      <button type="button" class="btn btn-outline btn-sm" onclick="window.print()"><i data-lucide="printer"></i> In phiếu</button>
      <button type="button" class="btn btn-primary btn-sm" onclick="closeSchedModal()">Đóng</button>
    </div>
  </div>
</dialog>

<script src="/assets/calendar.js?v=20261216"></script>
<script>
const EVENTS_DATA = <?= json_encode($eventsJson, JSON_UNESCAPED_UNICODE) ?>;
function esc(s) {
  return String(s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
}

function openScheduleDetail(idx) {
  const ev = EVENTS_DATA[idx];
  if (!ev) return;
  document.getElementById('saveEvent').onclick = () => downloadCalendar(ev);
  document.getElementById('smTitle').textContent = ev.title;
  let html = `<div style="display:flex;gap:.5rem;margin-bottom:.9rem;flex-wrap:wrap">
    <span class="badge ${ev.is_liturgy ? 'badge-navy' : 'badge-green'}">${esc(ev.kind_label)}</span>
    <span class="badge badge-gray">${esc(ev.time)}</span>
  </div>`;
  if (ev.location) html += `<p class="text-sm text-muted mb-3"><strong style="color:var(--navy-900)">Địa điểm:</strong> ${esc(ev.location)}</p>`;
  if (ev.notes) html += `<div style="padding:.85rem 1rem;background:var(--ivory-50);border:1px solid var(--ivory-200);border-radius:10px;font-size:.875rem;margin-bottom:1rem;white-space:pre-wrap">${esc(ev.notes)}</div>`;
  if (ev.is_liturgy) {
    html += `<div style="font-size: .8125rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--gold-700);margin-bottom:.6rem">Phiếu bài hát phụng vụ</div><div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem">`;
    for (const [k, v] of Object.entries(ev.songs)) {
      html += `<div style="padding:.55rem .75rem;background:var(--ivory-50);border:1px solid var(--ivory-200);border-radius:8px">
        <div style="font-size: .75rem;font-weight:700;color:var(--text-soft);text-transform:uppercase">${esc(k)}</div>
        <div style="font-size: .875rem;font-weight:600;color:${v ? 'var(--navy-900)' : 'var(--text-soft)'}">${esc(v || 'Chưa cập nhật')}</div>
      </div>`;
    }
    html += `</div>`;
  }
  document.getElementById('smBody').innerHTML = html;
  document.getElementById('schedModal').showModal();
}
function closeSchedModal() { document.getElementById('schedModal').close(); }
</script>
