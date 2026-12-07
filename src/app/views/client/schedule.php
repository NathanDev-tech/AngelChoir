<?php
$vnDays = ['Chúa Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
?>
<style>
.page-hero {
  position: relative;
  overflow: hidden;
  background: #081126;
  padding: 2.85rem 0 2.6rem;
  border-bottom: 1px solid rgba(244, 190, 94, .22);
}
.page-hero-bg {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: .7;
  pointer-events: none;
}
.page-hero .container { max-width: 1120px; position: relative; z-index: 2; }
.page-hero-title {
  font-family: 'Playfair Display', serif;
  font-size: 2rem;
  font-weight: 700;
  color: #fff;
  display: flex;
  align-items: center;
  gap: .85rem;
}
.page-hero-title .hi {
  width: 46px; height: 46px;
  background: rgba(244, 190, 94, .16);
  border: 1px solid rgba(244, 190, 94, .35);
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  color: var(--gold-400);
}
.page-hero-title .hi svg { width: 22px; height: 22px; }
.page-hero-sub { font-size: .9rem; color: rgba(255, 255, 255, .72); margin-top: .5rem; }

.schedule-wrap { max-width: 1120px; margin: 1.75rem auto 0; padding: 0 1.5rem 3rem; }

.filter-bar {
  background: #fff;
  border: 1px solid var(--ivory-200);
  border-radius: var(--radius-lg);
  padding: 1rem 1.25rem;
  margin-bottom: 1.5rem;
  display: flex;
  flex-wrap: wrap;
  gap: .75rem;
  align-items: center;
  box-shadow: var(--shadow-sm);
}
.filter-bar .form-control { width: auto; padding: .48rem .85rem; font-size: .825rem; }
.filter-bar .spacer { flex: 1; }

.event-card-full {
  background: #fff;
  border: 1px solid var(--ivory-200);
  border-left: 4px solid var(--navy-800);
  border-radius: var(--radius-lg);
  overflow: hidden;
  margin-bottom: 1rem;
  transition: box-shadow var(--dur), transform var(--dur);
  box-shadow: var(--shadow-sm);
}
.event-card-full.is-rehearsal { border-left-color: #16A34A; }
.event-card-full:hover { box-shadow: var(--shadow-md); }

.event-card-top {
  display: flex;
  align-items: flex-start;
  gap: 1.25rem;
  padding: 1.25rem 1.5rem;
}
.ev-date-cal {
  width: 64px;
  border-radius: 12px;
  overflow: hidden;
  border: 1px solid var(--ivory-200);
  flex-shrink: 0;
  text-align: center;
  background: var(--ivory-50);
}
.ev-date-cal .cal-month {
  background: var(--navy-900);
  color: #fff;
  font-size: .65rem;
  font-weight: 700;
  text-transform: uppercase;
  padding: .28rem 0;
  letter-spacing: .06em;
}
.is-rehearsal .ev-date-cal .cal-month { background: #15803D; }
.ev-date-cal .cal-day {
  font-size: 1.65rem;
  font-weight: 800;
  color: var(--slate-900);
  padding: .35rem 0 .2rem;
  line-height: 1;
  font-variant-numeric: tabular-nums;
}
.ev-date-cal .cal-year { font-size: .65rem; color: var(--slate-400); font-weight: 600; padding-bottom: .35rem; }

.ev-main { flex: 1; min-width: 0; }
.ev-main .badges { display: flex; gap: .5rem; align-items: center; margin-bottom: .45rem; flex-wrap: wrap; }
.ev-main h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.15rem;
  font-weight: 700;
  color: var(--slate-900);
  margin-bottom: .4rem;
}
.ev-meta { display: flex; align-items: center; gap: 1.1rem; flex-wrap: wrap; }
.ev-meta span { display: inline-flex; align-items: center; gap: .35rem; font-size: .8rem; color: var(--slate-500); }
.ev-meta span svg { width: 14px; height: 14px; color: var(--slate-400); }
.ev-actions { display: flex; align-items: center; gap: .5rem; flex-shrink: 0; }

.ev-notes {
  padding: .85rem 1.5rem;
  border-top: 1px solid var(--slate-100);
  background: var(--ivory-50);
  font-size: .84rem;
  color: var(--slate-600);
  display: flex;
  align-items: flex-start;
  gap: .5rem;
}
.ev-notes svg { width: 15px; height: 15px; color: var(--gold-600); flex-shrink: 0; margin-top: 2px; }

.song-plan-section {
  padding: 1.25rem 1.5rem 1.4rem;
  border-top: 1px solid var(--ivory-200);
  background: linear-gradient(180deg, #FFFDF8 0%, #FAF7EE 100%);
}
.song-plan-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: .9rem;
  flex-wrap: wrap;
}
.song-plan-head h4 {
  font-size: .75rem;
  font-weight: 700;
  color: var(--gold-700);
  text-transform: uppercase;
  letter-spacing: .08em;
  display: flex;
  align-items: center;
  gap: .45rem;
}
.song-plan-head h4 svg { width: 14px; height: 14px; }
.song-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: .65rem 1.25rem;
}
.song-row {
  display: flex;
  flex-direction: column;
  padding: .65rem .9rem;
  background: #fff;
  border: 1px solid var(--ivory-200);
  border-radius: var(--radius);
}
.song-row dt { color: var(--slate-400); font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; margin-bottom: .15rem; }
.song-row dd { color: var(--slate-900); font-weight: 600; font-size: .875rem; }
.song-row dd.empty { color: var(--slate-400); font-style: italic; font-weight: 400; }

.pagination-wrap { display: flex; justify-content: space-between; align-items: center; margin-top: 2rem; flex-wrap: wrap; gap: 1rem; }

@media (max-width: 640px) {
  .event-card-top { flex-direction: column; gap: .9rem; }
  .ev-date-cal { display: flex; align-items: center; width: auto; gap: .5rem; padding: .25rem .65rem; }
  .ev-date-cal .cal-month { background: none !important; color: var(--navy-800); padding: 0; font-size: .75rem; }
  .ev-date-cal .cal-day { font-size: 1.05rem; padding: 0; }
  .ev-date-cal .cal-year { padding: 0; font-size: .75rem; }
}
@media print {
  .site-header, .site-footer, .filter-bar, .ev-actions, .song-plan-head .btn { display: none !important; }
  .song-plan-section { display: block !important; }
}
</style>

<div class="page-hero">
  <img src="/assets/images/sacred-music-banner.svg" alt="" class="page-hero-bg" aria-hidden="true"/>
  <div class="container">
    <div class="page-hero-title">
      <div class="hi"><i data-lucide="calendar-days"></i></div>
      Lịch Ca Đoàn
    </div>
    <div class="page-hero-sub">Lịch tập hát, lịch phụng vụ và phiếu bài hát — Giáo xứ Bắc Hòa</div>
  </div>
</div>

<div class="schedule-wrap">

  <!-- Filter Bar -->
  <form method="GET" class="filter-bar">
    <div class="pill-tabs" role="group" aria-label="Loại lịch">
      <a href="?kind=&period=<?=urlencode($period)?>&month=<?=urlencode($month??'')?>" class="pill-tab <?=$kind===''?'active':''?>">Tất cả</a>
      <a href="?kind=liturgy&period=<?=urlencode($period)?>&month=<?=urlencode($month??'')?>" class="pill-tab <?=$kind==='liturgy'?'active':''?>"><i data-lucide="church"></i> Phụng vụ</a>
      <a href="?kind=rehearsal&period=<?=urlencode($period)?>&month=<?=urlencode($month??'')?>" class="pill-tab <?=$kind==='rehearsal'?'active':''?>"><i data-lucide="music"></i> Tập hát</a>
    </div>

    <input type="hidden" name="kind" value="<?=htmlspecialchars($kind)?>"/>

    <select name="period" class="form-control" onchange="this.form.submit()">
      <option value="upcoming" <?=$period==='upcoming'?'selected':''?>>Sắp tới</option>
      <option value="all"      <?=$period==='all'     ?'selected':''?>>Tất cả thời gian</option>
      <option value="past"     <?=$period==='past'    ?'selected':''?>>Đã qua</option>
    </select>

    <input type="month" name="month" class="form-control" value="<?=htmlspecialchars($month??'')?>" title="Lọc theo tháng"/>
    <div class="spacer"></div>
    <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="filter"></i> Áp dụng</button>
    <?php if ($kind || $period !== 'upcoming' || !empty($month)): ?>
      <a href="/lich" class="btn btn-outline btn-sm"><i data-lucide="rotate-ccw"></i> Đặt lại</a>
    <?php endif; ?>
  </form>

  <?php if (empty($events)): ?>
    <div class="empty-state">
      <div class="empty-icon"><i data-lucide="calendar-x"></i></div>
      <h4>Không có lịch trong khoảng thời gian này</h4>
      <p>Thử đổi bộ lọc sang "Tất cả thời gian" hoặc chọn tháng khác.</p>
      <a href="/lich?period=all" class="btn btn-outline btn-sm" style="margin-top:1rem">Xem tất cả lịch</a>
    </div>
  <?php else: ?>
    <?php
    $songFields = ['entrance','psalm','alleluia','offertory','communion','recessional'];
    $songLabels = ['Nhập Lễ','Đáp Ca','Tung Hô Tin Mừng','Dâng Lễ','Hiệp Lễ','Kết Lễ'];
    foreach ($events as $ev):
      $dt        = new DateTime($ev['starts_at']);
      $vnDay     = $vnDays[(int)$dt->format('w')];
      $isLiturgy = $ev['kind'] === 'liturgy';
      $songCount = count(array_filter(array_map(fn($k) => $ev[$k] ?? '', $songFields)));
      $hasSongs  = $isLiturgy && $songCount > 0;
    ?>
      <article class="event-card-full <?= $isLiturgy ? 'is-liturgy' : 'is-rehearsal' ?>">
        <div class="event-card-top">
          <div class="ev-date-cal">
            <div class="cal-month">Tháng <?= $dt->format('m') ?></div>
            <div class="cal-day"><?= $dt->format('d') ?></div>
            <div class="cal-year"><?= $dt->format('Y') ?></div>
          </div>
          <div class="ev-main">
            <div class="badges">
              <span class="badge <?= $isLiturgy ? 'badge-navy' : 'badge-green' ?>">
                <?= $isLiturgy ? '<i data-lucide="church"></i> Phụng vụ' : '<i data-lucide="music"></i> Tập hát' ?>
              </span>
              <span class="badge badge-gray"><?= $vnDay ?></span>
            </div>
            <h3><?= htmlspecialchars($ev['title']) ?></h3>
            <div class="ev-meta">
              <span><i data-lucide="clock"></i> <?= $dt->format('H:i') ?> · <?= $dt->format('d/m/Y') ?></span>
              <?php if ($ev['location']): ?>
                <span><i data-lucide="map-pin"></i> <?= htmlspecialchars($ev['location']) ?></span>
              <?php endif; ?>
              <?php if ($isLiturgy): ?>
                <span><i data-lucide="list-music"></i> <?= $songCount ?>/6 bài hát</span>
              <?php endif; ?>
            </div>
          </div>
          <div class="ev-actions">
            <?php if ($hasSongs): ?>
              <button type="button" class="btn btn-outline btn-sm toggle-songs" data-id="<?= $ev['id'] ?>">
                <i data-lucide="list-music"></i> Phiếu bài hát
              </button>
            <?php endif; ?>
          </div>
        </div>

        <?php if ($ev['notes']): ?>
          <div class="ev-notes">
            <i data-lucide="info"></i>
            <span><?= nl2br(htmlspecialchars($ev['notes'])) ?></span>
          </div>
        <?php endif; ?>

        <?php if ($hasSongs): ?>
          <div class="song-plan-section" id="songs-<?= $ev['id'] ?>" style="display:none">
            <div class="song-plan-head">
              <h4><i data-lucide="music-4"></i> Phiếu bài hát phụng vụ</h4>
              <button type="button" class="btn btn-outline btn-xs" onclick="window.print()">
                <i data-lucide="printer"></i> In phiếu bài
              </button>
            </div>
            <dl class="song-grid">
              <?php foreach ($songFields as $i => $key): ?>
                <div class="song-row">
                  <dt><?= $songLabels[$i] ?></dt>
                  <dd class="<?= empty($ev[$key]) ? 'empty' : '' ?>"><?= htmlspecialchars($ev[$key] ?: 'Chưa cập nhật') ?></dd>
                </div>
              <?php endforeach; ?>
            </dl>
          </div>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>

    <?php if ($paging['pages'] > 1): ?>
      <div class="pagination-wrap">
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

<script>
document.querySelectorAll('.toggle-songs').forEach(btn => {
  btn.addEventListener('click', () => {
    const panel = document.getElementById('songs-' + btn.dataset.id);
    if (!panel) return;
    const show = panel.style.display === 'none';
    panel.style.display = show ? 'block' : 'none';
    btn.classList.toggle('btn-primary', show);
    btn.classList.toggle('btn-outline', !show);
    btn.innerHTML = show
      ? '<i data-lucide="chevron-up"></i> Thu gọn'
      : '<i data-lucide="list-music"></i> Phiếu bài hát';
    lucide.createIcons();
  });
});
</script>
