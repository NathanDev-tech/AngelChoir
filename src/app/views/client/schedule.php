<?php
$vnDays = ['Chúa Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
$calMonth = (!empty($month) && preg_match('/^\d{4}-\d{2}$/', $month)) ? $month : date('Y-m');
[$calYear, $calMonNum] = array_map('intval', explode('-', $calMonth));
?>
<style>
.page-hero {
  position: relative; overflow: hidden;
  background: var(--navy-900);
  padding: 2.75rem 0 2.5rem;
  border-bottom: 1px solid rgba(198, 166, 106, .28);
}
.page-hero-bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .7; pointer-events: none; }
.page-hero .container { max-width: 1180px; position: relative; z-index: 2; }
.page-hero-title {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: clamp(1.85rem, 3.5vw, 2.45rem);
  font-weight: 700; color: #fff;
  display: flex; align-items: center; gap: .8rem;
}
.page-hero-title .hi {
  width: 44px; height: 44px; border-radius: 11px;
  background: rgba(198, 166, 106, .16); border: 1px solid rgba(198, 166, 106, .35);
  display: flex; align-items: center; justify-content: center; color: var(--gold-400);
}
.page-hero-title .hi svg { width: 21px; height: 21px; }
.page-hero-sub { font-size: .92rem; color: rgba(255, 255, 255, .75); margin-top: .45rem; }

.schedule-wrap { max-width: 1180px; margin: 1.75rem auto 0; padding: 0 1.5rem 3rem; }

/* Filter Bar */
.filter-card {
  background: #fff; border: 1px solid var(--ivory-200);
  border-radius: var(--radius-lg); padding: 1rem 1.25rem;
  margin-bottom: 1.5rem; box-shadow: var(--shadow-xs);
  display: flex; flex-direction: column; gap: .85rem;
}
.filter-row {
  display: flex; flex-wrap: wrap; gap: .65rem; align-items: center; justify-content: space-between;
}
.kind-pills {
  display: flex; flex-wrap: wrap; gap: .35rem;
}
.kind-pill {
  display: inline-flex; align-items: center; gap: .38rem;
  padding: .46rem .9rem; border-radius: var(--radius-full);
  font-size: .82rem; font-weight: 600;
  border: 1px solid var(--ivory-200); background: var(--ivory-50); color: var(--text-muted);
  transition: all var(--dur-fast);
}
.kind-pill svg { width: 14px; height: 14px; }
.kind-pill:hover { border-color: var(--navy-900); color: var(--navy-900); }
.kind-pill.active { background: var(--navy-900); border-color: var(--navy-900); color: #fff; }

.filter-controls {
  display: flex; flex-wrap: wrap; gap: .55rem; align-items: center;
}
.filter-controls .form-control { width: auto; padding: .48rem .8rem; font-size: .83rem; }

.view-switch {
  display: inline-flex; border: 1px solid var(--ivory-200); border-radius: var(--radius);
  overflow: hidden; background: var(--ivory-50);
}
.view-btn {
  display: inline-flex; align-items: center; gap: .38rem;
  padding: .48rem .85rem; font-size: .8rem; font-weight: 600; color: var(--text-muted);
}
.view-btn svg { width: 14px; height: 14px; }
.view-btn.active { background: var(--navy-900); color: #fff; }

/* List View Event Cards */
.event-card {
  background: #fff; border: 1px solid var(--ivory-200);
  border-left: 4px solid var(--navy-900);
  border-radius: var(--radius-lg); overflow: hidden; margin-bottom: .9rem;
  box-shadow: var(--shadow-xs); transition: box-shadow var(--dur-fast);
}
.event-card.is-rehearsal { border-left-color: var(--success-600); }
.event-card:hover { box-shadow: var(--shadow); }
.event-card-top {
  display: flex; align-items: flex-start; gap: 1.15rem; padding: 1.2rem 1.4rem;
}
.ev-cal {
  width: 60px; border-radius: 10px; overflow: hidden;
  border: 1px solid var(--ivory-200); text-align: center; flex-shrink: 0; background: var(--ivory-50);
}
.ev-cal .m { background: var(--navy-900); color: #fff; font-size: .64rem; font-weight: 700; text-transform: uppercase; padding: .24rem 0; }
.is-rehearsal .ev-cal .m { background: var(--success-600); }
.ev-cal .d { font-size: 1.55rem; font-weight: 700; color: var(--navy-900); padding: .3rem 0 .15rem; line-height: 1; font-variant-numeric: tabular-nums; }
.ev-cal .y { font-size: .64rem; color: var(--text-soft); padding-bottom: .3rem; }
.ev-main { flex: 1; min-width: 0; }
.ev-main h3 { font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.25rem; font-weight: 700; color: var(--navy-900); margin: .35rem 0; }
.ev-meta { display: flex; flex-wrap: wrap; gap: .9rem; font-size: .82rem; color: var(--text-muted); }
.ev-meta span { display: inline-flex; align-items: center; gap: .32rem; }
.ev-meta svg { width: 14px; height: 14px; color: var(--gold-700); }

/* Monthly Calendar View */
.cal-shell {
  background: #fff; border: 1px solid var(--ivory-200); border-radius: var(--radius-xl);
  overflow: hidden; box-shadow: var(--shadow-xs);
}
.cal-toolbar {
  display: flex; align-items: center; justify-content: space-between;
  padding: 1rem 1.35rem; background: var(--ivory-50); border-bottom: 1px solid var(--ivory-200);
}
.cal-toolbar h2 { font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.4rem; font-weight: 700; color: var(--navy-900); }
.cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); }
.cal-dow {
  padding: .6rem .35rem; text-align: center; font-size: .72rem; font-weight: 700;
  color: var(--text-muted); text-transform: uppercase; letter-spacing: .05em;
  border-bottom: 1px solid var(--ivory-200); background: #fff;
}
.cal-cell {
  min-height: 98px; padding: .45rem; border-right: 1px solid var(--ivory-200);
  border-bottom: 1px solid var(--ivory-200); background: #fff;
  display: flex; flex-direction: column; gap: .25rem;
}
.cal-cell:nth-child(7n) { border-right: none; }
.cal-cell.muted { background: var(--ivory-50); color: var(--text-soft); }
.cal-cell.today .cal-num { background: var(--gold-500); color: var(--navy-900); }
.cal-num {
  width: 24px; height: 24px; border-radius: 50%;
  display: inline-flex; align-items: center; justify-content: center;
  font-size: .76rem; font-weight: 700; color: var(--navy-900);
}
.cal-ev-chip {
  display: block; width: 100%; text-align: left;
  padding: .22rem .4rem; border-radius: 5px;
  font-size: .7rem; font-weight: 600;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  color: #fff; background: var(--navy-900);
}
.cal-ev-chip.rehearsal { background: var(--success-600); }

@media (max-width: 768px) {
  .schedule-wrap { padding: 0 1rem 2.5rem; }
  .event-card-top { flex-direction: column; gap: .85rem; padding: 1rem 1.15rem; }
  .ev-cal { display: flex; align-items: center; width: auto; gap: .5rem; padding: .25rem .6rem; }
  .ev-cal .m { background: none !important; color: var(--navy-900); padding: 0; font-size: .75rem; }
  .ev-cal .d { font-size: 1rem; padding: 0; }
  .ev-cal .y { padding: 0; font-size: .75rem; }
  .cal-cell { min-height: 64px; padding: .3rem; }
  .cal-ev-chip { font-size: .62rem; padding: .15rem .25rem; }
}
@media print {
  .site-header, .site-footer, .filter-card, .view-switch { display: none !important; }
}
</style>

<div class="page-hero">
  <img src="/assets/images/sacred-music-banner.svg?v=20261209" alt="" class="page-hero-bg" aria-hidden="true"/>
  <div class="container">
    <div class="page-hero-title">
      <div class="hi"><i data-lucide="calendar-days"></i></div>
      Lịch Sinh Hoạt Ca Đoàn
    </div>
    <p class="page-hero-sub">Lịch tập hát hàng tuần, lịch phụng vụ Thánh lễ và phiếu bài hát — Giáo xứ Bắc Hòa</p>
  </div>
</div>

<div class="schedule-wrap">

  <!-- Filter & Mode Bar -->
  <form method="GET" class="filter-card">
    <div class="filter-row">
      <div class="kind-pills" role="group" aria-label="Lọc theo loại lịch">
        <a href="?kind=&period=<?=urlencode($period)?>&month=<?=urlencode($month??'')?>" class="kind-pill <?=$kind===''?'active':''?>">Tất cả</a>
        <a href="?kind=liturgy&period=<?=urlencode($period)?>&month=<?=urlencode($month??'')?>" class="kind-pill <?=$kind==='liturgy'?'active':''?>"><i data-lucide="church"></i> Phụng vụ</a>
        <a href="?kind=rehearsal&period=<?=urlencode($period)?>&month=<?=urlencode($month??'')?>" class="kind-pill <?=$kind==='rehearsal'?'active':''?>"><i data-lucide="music"></i> Tập hát</a>
      </div>

      <div class="view-switch" role="tablist" aria-label="Chế độ hiển thị lịch">
        <button type="button" class="view-btn active" id="btnListView" onclick="setViewMode('list')"><i data-lucide="list"></i> Danh sách</button>
        <button type="button" class="view-btn" id="btnCalView" onclick="setViewMode('calendar')"><i data-lucide="calendar"></i> Lịch tháng</button>
      </div>
    </div>

    <div class="filter-row">
      <div class="filter-controls">
        <input type="hidden" name="kind" value="<?=htmlspecialchars($kind)?>"/>
        <select name="period" class="form-control" onchange="this.form.submit()" aria-label="Khoảng thời gian">
          <option value="upcoming" <?=$period==='upcoming'?'selected':''?>>Sắp tới</option>
          <option value="all"      <?=$period==='all'     ?'selected':''?>>Tất cả thời gian</option>
          <option value="past"     <?=$period==='past'    ?'selected':''?>>Đã qua</option>
        </select>
        <input type="month" name="month" class="form-control" value="<?=htmlspecialchars($month??'')?>" aria-label="Lọc theo tháng năm"/>
        <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="filter"></i> Lọc</button>
        <?php if ($kind || $period !== 'upcoming' || !empty($month)): ?>
          <a href="/lich" class="btn btn-outline btn-sm"><i data-lucide="rotate-ccw"></i> Đặt lại bộ lọc</a>
        <?php endif; ?>
      </div>
      <span class="text-xs text-muted">Tập hát cố định: Thứ Bảy 19:00 · Thánh lễ CN: 05:00 &amp; 09:00</span>
    </div>
  </form>

  <?php
  $eventsJson = [];
  $songFields = ['entrance','psalm','alleluia','offertory','communion','recessional'];
  $songLabels = ['Nhập Lễ','Đáp Ca','Tung Hô Tin Mừng','Dâng Lễ','Hiệp Lễ','Kết Lễ'];
  foreach ($events as $ev) {
    $dt = new DateTime($ev['starts_at']);
    $vnDay = $vnDays[(int)$dt->format('w')];
    $isLiturgy = $ev['kind'] === 'liturgy';
    $songs = [];
    foreach ($songFields as $i => $k) { $songs[$songLabels[$i]] = $ev[$k] ?? ''; }
    $eventsJson[] = [
      'id'         => $ev['id'],
      'date'       => $dt->format('Y-m-d'),
      'day'        => (int)$dt->format('d'),
      'time_short' => $dt->format('H:i'),
      'title'      => $ev['title'],
      'kind'       => $ev['kind'],
      'kind_label' => $isLiturgy ? 'Phụng vụ' : 'Tập hát',
      'time'       => $vnDay . ', ' . $dt->format('d/m/Y · H:i'),
      'location'   => $ev['location'] ?? '',
      'notes'      => $ev['notes'] ?? '',
      'is_liturgy' => $isLiturgy,
      'songs'      => $songs,
    ];
  }
  ?>

  <!-- LIST VIEW -->
  <div id="listViewPanel">
    <?php if (empty($events)): ?>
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
        $dt        = new DateTime($ev['starts_at']);
        $vnDay     = $vnDays[(int)$dt->format('w')];
        $isLiturgy = $ev['kind'] === 'liturgy';
        $songCount = count(array_filter(array_map(fn($k) => $ev[$k] ?? '', $songFields)));
      ?>
        <article class="event-card <?= $isLiturgy ? 'is-liturgy' : 'is-rehearsal' ?>">
          <div class="event-card-top">
            <div class="ev-cal">
              <div class="m">Th<?= $dt->format('m') ?></div>
              <div class="d"><?= $dt->format('d') ?></div>
              <div class="y"><?= $dt->format('Y') ?></div>
            </div>
            <div class="ev-main">
              <div style="display:flex;gap:.45rem;align-items:center;flex-wrap:wrap">
                <span class="badge <?= $isLiturgy ? 'badge-navy' : 'badge-green' ?>"><?= $isLiturgy ? 'Phụng vụ' : 'Tập hát' ?></span>
                <span class="badge badge-gray"><?= $vnDay ?></span>
              </div>
              <h3><?= htmlspecialchars($ev['title']) ?></h3>
              <div class="ev-meta">
                <span><i data-lucide="clock"></i> <?= $dt->format('H:i') ?> · <?= $dt->format('d/m/Y') ?></span>
                <?php if ($ev['location']): ?><span><i data-lucide="map-pin"></i> <?= htmlspecialchars($ev['location']) ?></span><?php endif; ?>
                <?php if ($isLiturgy): ?><span><i data-lucide="list-music"></i> <?= $songCount ?>/6 bài hát</span><?php endif; ?>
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

  <!-- MONTHLY CALENDAR VIEW -->
  <div id="calViewPanel" style="display:none">
    <div class="cal-shell">
      <div class="cal-toolbar">
        <button type="button" class="btn btn-outline btn-xs" onclick="shiftMonth(-1)"><i data-lucide="chevron-left"></i> Tháng trước</button>
        <h2 id="calMonthTitle">Tháng <?= $calMonNum ?> / <?= $calYear ?></h2>
        <button type="button" class="btn btn-outline btn-xs" onclick="shiftMonth(1)">Tháng sau <i data-lucide="chevron-right"></i></button>
      </div>
      <div class="cal-grid">
        <div class="cal-dow">CN</div><div class="cal-dow">T2</div><div class="cal-dow">T3</div>
        <div class="cal-dow">T4</div><div class="cal-dow">T5</div><div class="cal-dow">T6</div><div class="cal-dow">T7</div>
      </div>
      <div class="cal-grid" id="calDaysGrid"></div>
    </div>
  </div>

</div>

<!-- Event Detail Modal -->
<div id="schedModal" class="modal-overlay" style="display:none" onclick="if(event.target===this)closeSchedModal()">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title" id="smTitle">Chi tiết lịch</div>
      <button type="button" class="modal-close" onclick="closeSchedModal()" aria-label="Đóng"><i data-lucide="x" style="width:16px;height:16px"></i></button>
    </div>
    <div class="modal-body" id="smBody"></div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline btn-sm" onclick="window.print()"><i data-lucide="printer"></i> In phiếu</button>
      <button type="button" class="btn btn-primary btn-sm" onclick="closeSchedModal()">Đóng</button>
    </div>
  </div>
</div>

<script>
const EVENTS_DATA = <?= json_encode($eventsJson, JSON_UNESCAPED_UNICODE) ?>;
let curYear = <?= $calYear ?>;
let curMonth = <?= $calMonNum ?>;

function setViewMode(mode) {
  const isCal = mode === 'calendar';
  document.getElementById('listViewPanel').style.display = isCal ? 'none' : 'block';
  document.getElementById('calViewPanel').style.display  = isCal ? 'block' : 'none';
  document.getElementById('btnListView').classList.toggle('active', !isCal);
  document.getElementById('btnCalView').classList.toggle('active', isCal);
  if (isCal) renderCalendar();
}

function shiftMonth(delta) {
  curMonth += delta;
  if (curMonth > 12) { curMonth = 1; curYear++; }
  if (curMonth < 1)  { curMonth = 12; curYear--; }
  renderCalendar();
}

function renderCalendar() {
  document.getElementById('calMonthTitle').textContent = `Tháng ${curMonth} / ${curYear}`;
  const grid = document.getElementById('calDaysGrid');
  grid.innerHTML = '';

  const firstDow = new Date(curYear, curMonth - 1, 1).getDay();
  const daysInMon = new Date(curYear, curMonth, 0).getDate();
  const today = new Date();
  const todayKey = `${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')}`;

  for (let i = 0; i < firstDow; i++) {
    const empty = document.createElement('div');
    empty.className = 'cal-cell muted';
    grid.appendChild(empty);
  }

  for (let d = 1; d <= daysInMon; d++) {
    const key = `${curYear}-${String(curMonth).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
    const cell = document.createElement('div');
    cell.className = 'cal-cell' + (key === todayKey ? ' today' : '');
    const num = document.createElement('span');
    num.className = 'cal-num';
    num.textContent = d;
    cell.appendChild(num);

    EVENTS_DATA.forEach((ev, idx) => {
      if (ev.date === key) {
        const chip = document.createElement('button');
        chip.type = 'button';
        chip.className = 'cal-ev-chip ' + (ev.kind === 'rehearsal' ? 'rehearsal' : '');
        chip.textContent = `${ev.time_short} ${ev.title}`;
        chip.onclick = () => openScheduleDetail(idx);
        cell.appendChild(chip);
      }
    });
    grid.appendChild(cell);
  }
}

function esc(s) {
  return String(s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
}

function openScheduleDetail(idx) {
  const ev = EVENTS_DATA[idx];
  if (!ev) return;
  document.getElementById('smTitle').textContent = ev.title;
  let html = `<div style="display:flex;gap:.5rem;margin-bottom:.9rem;flex-wrap:wrap">
    <span class="badge ${ev.is_liturgy ? 'badge-navy' : 'badge-green'}">${esc(ev.kind_label)}</span>
    <span class="badge badge-gray">${esc(ev.time)}</span>
  </div>`;
  if (ev.location) html += `<p class="text-sm text-muted mb-3"><strong style="color:var(--navy-900)">Địa điểm:</strong> ${esc(ev.location)}</p>`;
  if (ev.notes) html += `<div style="padding:.85rem 1rem;background:var(--ivory-50);border:1px solid var(--ivory-200);border-radius:10px;font-size:.875rem;margin-bottom:1rem;white-space:pre-wrap">${esc(ev.notes)}</div>`;
  if (ev.is_liturgy) {
    html += `<div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--gold-700);margin-bottom:.6rem">Phiếu bài hát phụng vụ</div><div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem">`;
    for (const [k, v] of Object.entries(ev.songs)) {
      html += `<div style="padding:.55rem .75rem;background:var(--ivory-50);border:1px solid var(--ivory-200);border-radius:8px">
        <div style="font-size:.68rem;font-weight:700;color:var(--text-soft);text-transform:uppercase">${esc(k)}</div>
        <div style="font-size:.84rem;font-weight:600;color:${v ? 'var(--navy-900)' : 'var(--text-soft)'}">${esc(v || 'Chưa cập nhật')}</div>
      </div>`;
    }
    html += `</div>`;
  }
  document.getElementById('smBody').innerHTML = html;
  document.getElementById('schedModal').style.display = 'flex';
}
function closeSchedModal() { document.getElementById('schedModal').style.display = 'none'; }
</script>
