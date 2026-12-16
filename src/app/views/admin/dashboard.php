<style>
.kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
.kpi {
  background: #fff;
  border: 1px solid var(--ivory-200);
  border-radius: var(--radius-lg);
  padding: 1.25rem 1.35rem;
  display: flex;
  align-items: center;
  gap: 1rem;
  box-shadow: var(--shadow-sm);
}
.kpi-icon {
  width: 48px; height: 48px;
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}
.kpi-icon svg { width: 22px; height: 22px; }
.kpi-num { font-size: 1.8rem; font-weight: 800; line-height: 1; color: var(--slate-900); font-variant-numeric: tabular-nums; }
.kpi-label { font-size: .78rem; color: var(--slate-500); margin-top: .25rem; font-weight: 600; }

/* Voice Distribution Card */
.vp-dist-card { margin-bottom: 1.5rem; }
.vp-bar {
  display: flex;
  height: 10px;
  border-radius: var(--radius-full);
  overflow: hidden;
  background: var(--slate-100);
  gap: 2px;
  margin-bottom: 1rem;
}
.vp-seg { height: 100%; transition: width .4s var(--ease); }
.vp-legend {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: .75rem;
}
.vp-leg-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: .55rem .8rem;
  background: var(--ivory-50);
  border: 1px solid var(--ivory-200);
  border-radius: var(--radius);
  font-size: .8rem;
}
.vp-leg-left { display: flex; align-items: center; gap: .45rem; font-weight: 600; color: var(--slate-700); }
.vp-dot { width: 9px; height: 9px; border-radius: 50%; flex-shrink: 0; }

.dash-grid { display: grid; grid-template-columns: 1.35fr 1fr; gap: 1.5rem; }
.ev-row {
  display: flex;
  align-items: center;
  gap: .875rem;
  padding: .85rem 0;
  border-bottom: 1px solid var(--slate-100);
}
.ev-row:last-child { border-bottom: none; }
.ev-row .erd {
  width: 48px;
  padding: .4rem 0;
  border-radius: 10px;
  text-align: center;
  background: var(--ivory-100);
  border: 1px solid var(--ivory-200);
  flex-shrink: 0;
}
.ev-row .erd .d { font-size: 1.15rem; font-weight: 800; color: var(--navy-900); line-height: 1.1; font-variant-numeric: tabular-nums; }
.ev-row .erd .m { font-size: .6rem; color: var(--slate-500); text-transform: uppercase; font-weight: 700; margin-top: 2px; }
.ev-row .eri { flex: 1; min-width: 0; }
.ev-row .eri h4 { font-size: .9rem; font-weight: 700; color: var(--slate-900); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.ev-row .eri p { font-size: .76rem; color: var(--slate-500); margin-top: 2px; display: flex; align-items: center; gap: .3rem; }
.ev-row .eri p svg { width: 12px; height: 12px; }

.app-row {
  display: flex;
  align-items: center;
  gap: .75rem;
  padding: .75rem 0;
  border-bottom: 1px solid var(--slate-100);
}
.app-row:last-child { border-bottom: none; }
.app-row .ar-info { flex: 1; min-width: 0; }
.app-row .ar-info strong { display: block; font-size: .86rem; font-weight: 700; color: var(--slate-900); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.app-row .ar-info span { font-size: .74rem; color: var(--slate-500); }

.quick-actions { display: grid; grid-template-columns: repeat(2, 1fr); gap: .75rem; }
.qa-btn {
  display: flex;
  align-items: center;
  gap: .75rem;
  padding: .85rem 1rem;
  background: var(--ivory-50);
  border: 1px solid var(--ivory-200);
  border-radius: var(--radius-lg);
  transition: all var(--dur-fast);
  color: var(--slate-700);
}
.qa-btn:hover { border-color: var(--navy-800); background: #fff; color: var(--navy-900); box-shadow: var(--shadow-sm); }
.qa-btn .qi { width: 36px; height: 36px; border-radius: var(--radius); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.qa-btn .qi svg { width: 17px; height: 17px; }
.qa-btn strong { display: block; font-size: .83rem; font-weight: 700; }
.qa-btn span { display: block; font-size: .71rem; color: var(--slate-500); margin-top: 1px; }

@media (max-width: 1120px) {
  .kpi-grid { grid-template-columns: repeat(2, 1fr); }
  .dash-grid { grid-template-columns: 1fr; }
  .vp-legend { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 640px) {
  .vp-legend { grid-template-columns: repeat(2, 1fr); }
  .quick-actions { grid-template-columns: 1fr; }
  .kpi { flex-direction: column; align-items: flex-start; padding: 1rem; gap: .65rem; }
}
.dash-header {
  border-radius: var(--radius-lg); padding: 1.65rem; align-items: center;
  background: linear-gradient(100deg, #41121ff5, #5f1d30db 52%, #50132598),
              url('/assets/images/angel-choir.webp') right 32% / cover;
}
.dash-header .page-header-left h1 { color: white; font-size: 2.4rem; }
.dash-header .page-header-left p { color: #ffe6cd; }
.kpi:hover { border-color: var(--gold-500); box-shadow: var(--shadow); }
.kpi .kpi-num { font-variant-numeric: tabular-nums; color: var(--navy-900); }
.dash-grid > * { min-width: 0; }
</style>

<div class="page-header dash-header">
  <div class="page-header-left">
    <h1>Bảng điều hành</h1>
    <p>Ca Đoàn Thiên Thần · Giáo xứ Bắc Hòa</p>
  </div>
  <div class="page-header-actions">
    <?php
      $connInfo = $connection_info ?? ['db_connected' => true, 'db_mode' => 'PostgreSQL', 'supabase_auth' => false];
    ?>
    <span class="badge <?= $connInfo['db_connected'] ? 'badge-green' : 'badge-red' ?>" style="padding:.45rem .8rem">
      <i data-lucide="<?= $connInfo['db_connected'] ? 'database' : 'alert-triangle' ?>"></i>
      <?= $connInfo['db_connected'] ? htmlspecialchars($connInfo['db_mode']) : 'DB chưa kết nối' ?>
    </span>
    <a href="/admin/events/week" class="btn btn-outline btn-sm"><i data-lucide="calendar-plus"></i> Lịch tuần</a>
    <a href="/admin/announcements/add" class="btn btn-gold btn-sm"><i data-lucide="bell-plus"></i> Soạn thông báo</a>
  </div>
</div>

<?php if (!empty($_GET['seeded'])): ?>
  <div class="alert alert-success"><i data-lucide="sparkles"></i> Đã tạo dữ liệu mẫu Ca Đoàn (8 ca viên 4 bè, 2 lịch sinh hoạt và 1 thông báo)!</div>
<?php endif; ?>

<?php if (empty($connInfo['db_connected'])): ?>
  <div class="alert alert-danger">
    <i data-lucide="alert-circle"></i>
    <div>
      <strong>Chưa kết nối được cơ sở dữ liệu (<?= htmlspecialchars($connInfo['db_mode']) ?>):</strong>
      Hãy kiểm tra biến <code>DATABASE_URL</code> (Supabase Connection String) trong file <code>.env</code> hoặc cấu hình PostgreSQL.
      <?php if (!empty($connInfo['db_error']) && function_exists('env') && env('APP_DEBUG', false)): ?>
        <div style="margin-top:.35rem;font-size:.78rem;opacity:.85"><?= htmlspecialchars($connInfo['db_error']) ?></div>
      <?php endif; ?>
    </div>
  </div>
<?php elseif (($stats['total_members'] ?? 0) === 0 && ($stats['upcoming_events'] ?? 0) === 0): ?>
  <div class="alert alert-info" style="align-items:center;justify-content:space-between;flex-wrap:wrap">
    <div style="display:flex;align-items:flex-start;gap:.65rem">
      <i data-lucide="sparkles"></i>
      <div>
        <strong>Cơ sở dữ liệu hiện đang trống.</strong> Bạn có thể tự thêm hồ sơ mới hoặc tạo nhanh bộ dữ liệu mẫu Ca Đoàn để xem trước giao diện đầy đủ.
      </div>
    </div>
    <form method="POST" action="/admin/seed-sample" style="margin:0">
      <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="wand-2"></i> Tạo dữ liệu mẫu</button>
    </form>
  </div>
<?php endif; ?>

<!-- KPI Cards -->
<div class="kpi-grid">
  <a class="kpi" href="/admin/members">
    <div class="kpi-icon" style="background:var(--navy-50);color:var(--navy-800)"><i data-lucide="users"></i></div>
    <div>
      <div class="kpi-num"><?= (int)($stats['total_members'] ?? 0) ?></div>
      <div class="kpi-label">Ca viên đang sinh hoạt</div>
    </div>
  </a>
  <a class="kpi" href="/admin/events?period=upcoming">
    <div class="kpi-icon" style="background:var(--gold-50);color:var(--gold-700)"><i data-lucide="calendar-days"></i></div>
    <div>
      <div class="kpi-num"><?= (int)($stats['upcoming_events'] ?? 0) ?></div>
      <div class="kpi-label">Lịch sắp tới</div>
    </div>
  </a>
  <a class="kpi" href="/admin/attendance/stats">
    <div class="kpi-icon" style="background:#ECFDF5;color:#047857"><i data-lucide="check-circle-2"></i></div>
    <div>
      <div class="kpi-num"><?= $stats['attendance_rate'] !== null ? $stats['attendance_rate'] . '%' : '—' ?></div>
      <div class="kpi-label">Chuyên cần trung bình</div>
    </div>
  </a>
  <a class="kpi" href="/admin/applications?status=pending">
    <div class="kpi-icon" style="background:#FEF3C7;color:#92400E"><i data-lucide="clipboard-list"></i></div>
    <div>
      <div class="kpi-num" style="color:<?= ($stats['pending_apps'] ?? 0) > 0 ? '#C68B2C' : 'var(--slate-900)' ?>"><?= (int)($stats['pending_apps'] ?? 0) ?></div>
      <div class="kpi-label">Đơn chờ duyệt</div>
    </div>
  </a>
</div>

<!-- Voice Part Breakdown -->
<?php
$vc = $voice_counts ?? ['Soprano'=>0,'Alto'=>0,'Tenor'=>0,'Bass'=>0,'Chưa xếp'=>0];
$vcTotal = max(1, array_sum($vc));
$vpMeta = [
  'Soprano'  => ['#DB2777', 'Soprano'],
  'Alto'     => ['#7C3AED', 'Alto'],
  'Tenor'    => ['#2563EB', 'Tenor'],
  'Bass'     => ['#059669', 'Bass'],
  'Chưa xếp' => ['#94A3B8', 'Chưa xếp'],
];
?>
<div class="card vp-dist-card">
  <div class="card-header">
    <div class="card-title">
      <div class="icon-wrap" style="background:var(--ivory-100);color:var(--navy-900)"><i data-lucide="music-4"></i></div>
      Phân bổ 4 bè ca viên
    </div>
    <a href="/admin/members" class="btn btn-ghost btn-xs" style="color:var(--navy-800)">Quản lý ca viên <i data-lucide="arrow-right"></i></a>
  </div>
  <div class="card-body">
    <div class="vp-bar" role="img" aria-label="Tỷ lệ các bè">
      <?php foreach ($vpMeta as $key => [$color, $lbl]):
        $cnt = (int)($vc[$key] ?? 0);
        if ($cnt <= 0) continue;
        $pct = round($cnt / $vcTotal * 100, 2);
      ?>
        <div class="vp-seg" style="width:<?= $pct ?>%;background:<?= $color ?>" title="<?= $lbl ?>: <?= $cnt ?>"></div>
      <?php endforeach; ?>
    </div>
    <div class="vp-legend">
      <?php foreach ($vpMeta as $key => [$color, $lbl]): ?>
        <div class="vp-leg-item">
          <span class="vp-leg-left"><span class="vp-dot" style="background:<?= $color ?>"></span><?= $lbl ?></span>
          <strong class="tabular-nums"><?= (int)($vc[$key] ?? 0) ?></strong>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- 2-col -->
<div class="dash-grid">
  <!-- Left: Lịch sắp tới + Thao tác nhanh -->
  <div style="display:flex;flex-direction:column;gap:1.5rem">
    <div class="card">
      <div class="card-header">
        <div class="card-title"><div class="icon-wrap" style="background:var(--navy-50);color:var(--navy-800)"><i data-lucide="calendar-days"></i></div>Lịch sắp tới</div>
        <a href="/admin/events" class="btn btn-ghost btn-xs" style="color:var(--navy-800)">Xem tất cả <i data-lucide="arrow-right"></i></a>
      </div>
      <div class="card-body" style="padding:.5rem 1.5rem">
        <?php if (empty($upcoming_events)): ?>
          <div class="empty-state" style="padding:2rem 1rem;margin:.75rem 0">
            <div class="empty-icon"><i data-lucide="calendar-x"></i></div>
            <h4>Chưa có lịch sắp tới</h4>
            <a href="/admin/events/add" class="btn btn-primary btn-xs" style="margin-top:.75rem"><i data-lucide="plus"></i> Thêm lịch</a>
          </div>
        <?php else: ?>
          <?php foreach ($upcoming_events as $ev): $dt = (new DateTimeImmutable($ev['starts_at']))->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh')); ?>
            <div class="ev-row">
              <div class="erd">
                <div class="d"><?= $dt->format('d') ?></div>
                <div class="m">Th<?= $dt->format('m') ?></div>
              </div>
              <div class="eri">
                <h4><a href="/admin/events/<?= $ev['id'] ?><?= $ev['kind'] === 'liturgy' ? '#songPlanCard' : '' ?>"><?= htmlspecialchars($ev['title']) ?></a></h4>
                <p><i data-lucide="clock"></i> <?= $dt->format('H:i · d/m') ?><?= $ev['location'] ? ' · ' . htmlspecialchars($ev['location']) : '' ?></p>
              </div>
              <span class="badge <?= $ev['kind']==='liturgy'?'badge-navy':'badge-green' ?>"><?= $ev['kind']==='liturgy'?'Phụng vụ':'Tập hát' ?></span>
              <a href="/admin/attendance/<?= $ev['id'] ?>" class="btn btn-outline btn-xs" aria-label="Điểm danh"><i data-lucide="check-circle-2"></i> Điểm danh</a>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <div class="card-title"><div class="icon-wrap" style="background:var(--ivory-100);color:var(--navy-900)"><i data-lucide="zap"></i></div>Thao tác nhanh</div>
      </div>
      <div class="card-body">
        <div class="quick-actions">
          <a href="/admin/members/add"       class="qa-btn"><div class="qi" style="background:var(--navy-50);color:var(--navy-800)"><i data-lucide="user-plus"></i></div><div><strong>Thêm ca viên</strong><span>Tạo hồ sơ mới</span></div></a>
          <a href="/admin/events/add"        class="qa-btn"><div class="qi" style="background:var(--gold-50);color:var(--gold-700)"><i data-lucide="calendar-plus"></i></div><div><strong>Thêm lịch</strong><span>Tập hát / Lễ</span></div></a>
          <a href="/admin/announcements/add" class="qa-btn"><div class="qi" style="background:#F5F3FF;color:#6D28D9"><i data-lucide="bell-plus"></i></div><div><strong>Soạn thông báo</strong><span>Gửi đến ca viên</span></div></a>
          <a href="/admin/attendance/stats"  class="qa-btn"><div class="qi" style="background:#ECFDF5;color:#047857"><i data-lucide="bar-chart-2"></i></div><div><strong>Chuyên cần</strong><span>Xem bảng thống kê</span></div></a>
        </div>
      </div>
    </div>
  </div>

  <!-- Right: Đơn chờ duyệt + Thông báo gần đây -->
  <div style="display:flex;flex-direction:column;gap:1.5rem">
    <div class="card">
      <div class="card-header">
        <div class="card-title"><div class="icon-wrap" style="background:#FEF3C7;color:#92400E"><i data-lucide="clipboard-list"></i></div>Đơn chờ duyệt</div>
        <a href="/admin/applications" class="btn btn-ghost btn-xs" style="color:var(--navy-800)">Tất cả <i data-lucide="arrow-right"></i></a>
      </div>
      <div class="card-body" style="padding:.6rem 1.5rem 1.25rem">
        <?php if (empty($pending_applications)): ?>
          <div class="empty-state" style="padding:1.5rem 1rem;margin:.5rem 0">
            <div class="empty-icon"><i data-lucide="inbox"></i></div>
            <h4>Không có đơn chờ duyệt</h4>
          </div>
        <?php else: ?>
          <?php foreach ($pending_applications as $app): ?>
            <div class="app-row">
              <div class="member-avatar"><?= mb_strtoupper(mb_substr($app['name'], 0, 1)) ?></div>
              <div class="ar-info">
                <strong><?= htmlspecialchars($app['name']) ?></strong>
                <span><?= htmlspecialchars($app['phone']) ?> · <?= date('d/m/Y', strtotime($app['created_at'])) ?></span>
              </div>
              <a href="/admin/applications/<?= $app['id'] ?>" class="btn btn-gold btn-xs">Xem xét</a>
            </div>
          <?php endforeach; ?>
          <?php if (($stats['pending_apps'] ?? 0) > count($pending_applications)): ?>
            <a href="/admin/applications?status=pending" class="btn btn-outline btn-sm w-full" style="margin-top:.75rem">
              Xem tất cả <?= (int)$stats['pending_apps'] ?> đơn chờ duyệt
            </a>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <div class="card-title"><div class="icon-wrap" style="background:var(--gold-50);color:var(--gold-700)"><i data-lucide="bell"></i></div>Thông báo gần đây</div>
        <a href="/admin/announcements/add" class="btn btn-gold btn-xs"><i data-lucide="plus"></i> Soạn</a>
      </div>
      <div class="card-body" style="padding:.5rem 1.5rem 1rem">
        <?php if (empty($recent_announcements)): ?>
          <div class="empty-state" style="padding:1.5rem 1rem;margin:.5rem 0">
            <div class="empty-icon"><i data-lucide="bell-off"></i></div>
            <h4>Chưa có thông báo</h4>
          </div>
        <?php else: ?>
          <?php foreach ($recent_announcements as $ann): ?>
            <a href="/admin/announcements/<?= $ann['id'] ?>" style="display:block;padding:.75rem 0;border-bottom:1px solid var(--slate-100)">
              <div style="display:flex;align-items:center;gap:.4rem;margin-bottom:.25rem">
                <?php if ($ann['pinned']): ?><span class="badge badge-gold"><i data-lucide="pin"></i> Ghim</span><?php endif; ?>
                <span style="font-size:.72rem;color:var(--slate-400)"><?= date('d/m/Y · H:i', strtotime($ann['published_at'])) ?></span>
              </div>
              <div style="font-size:.88rem;font-weight:700;color:var(--slate-900)"><?= htmlspecialchars($ann['title']) ?></div>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
