<div class="page-header">
  <div class="page-header-left">
    <h1>Bảng điều hành</h1>
    <?php $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh')); ?>
    <p><?= WeeklySchedule::DAYS[$now->format('w')] ?>, ngày <?= $now->format('d/m/Y') ?></p>
  </div>
  <div class="page-header-actions">
    <?php
      $connInfo = $connection_info ?? ['db_connected' => true, 'db_mode' => 'PostgreSQL', 'supabase_auth' => false];
    ?>
    <a href="/admin/events/week" class="btn btn-outline btn-sm"><i data-lucide="calendar-plus"></i> Lịch tuần</a>
    <a href="/admin/announcements/add" class="btn btn-primary btn-sm"><i data-lucide="bell-plus"></i> Soạn thông báo</a>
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
        <div style="margin-top:.35rem;font-size: .8125rem;opacity:.85"><?= htmlspecialchars($connInfo['db_error']) ?></div>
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

<nav class="summary-links" aria-label="Tổng quan ca đoàn">
  <a href="/admin/members"><strong><?= (int)($stats['total_members'] ?? 0) ?></strong>Ca viên hoạt động</a>
  <a href="/admin/events?period=upcoming"><strong><?= (int)($stats['upcoming_events'] ?? 0) ?></strong>Buổi sắp tới</a>
  <a href="/admin/attendance/stats"><strong><?= $stats['attendance_rate'] !== null ? $stats['attendance_rate'] . '%' : '—' ?></strong>Chuyên cần</a>
  <a href="/admin/applications?status=pending"><strong><?= (int)($stats['pending_apps'] ?? 0) ?></strong>Đơn chờ duyệt</a>
</nav>

<div class="dash-grid">

  <div class="dash-column">
    <div class="card">
      <div class="card-header">
        <div class="card-title">Lịch sắp tới</div>
        <a href="/admin/events" class="btn btn-ghost btn-xs" style="color:var(--navy-800)">Xem tất cả <i data-lucide="arrow-right"></i></a>
      </div>
      <div class="card-body">
        <?php if (empty($upcoming_events)): ?>
          <div class="empty-state" style="padding:2rem 1rem;margin:.75rem 0">
            <div class="empty-icon"><i data-lucide="calendar-x"></i></div>
            <h4>Chưa có lịch sắp tới</h4>
            <a href="/admin/events/add" class="btn btn-primary btn-xs" style="margin-top:.75rem"><i data-lucide="plus"></i> Thêm lịch</a>
          </div>
        <?php else: ?>
          <?php foreach ($upcoming_events as $ev): $dt = (new DateTimeImmutable($ev['starts_at']))->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh')); ?>
            <div class="ev-row">
              <time datetime="<?= $dt->format('c') ?>"><?= $dt->format('H:i') ?><span><?= $dt->format('d/m') ?></span></time>
              <div>
                <h4><a href="/admin/events/<?= $ev['id'] ?><?= $ev['kind'] === 'liturgy' ? '#songPlanCard' : '' ?>"><?= htmlspecialchars($ev['title']) ?></a></h4>
                <p><?= $ev['kind'] === 'liturgy' ? 'Phụng vụ' : 'Tập hát' ?><?= $ev['location'] ? ' · ' . htmlspecialchars($ev['location']) : '' ?></p>
              </div>
              <a href="/admin/attendance/<?= $ev['id'] ?>" class="btn btn-outline btn-xs" aria-label="Điểm danh"><i data-lucide="check-circle-2"></i> Điểm danh</a>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <nav class="quick-actions" aria-label="Thao tác nhanh">
      <a href="/admin/members/add"><i data-lucide="user-plus"></i> Thêm ca viên</a>
      <a href="/admin/events/add"><i data-lucide="calendar-plus"></i> Thêm buổi</a>
      <a href="/admin/attendance/stats"><i data-lucide="chart-column"></i> Thống kê</a>
    </nav>
  </div>


  <div class="dash-column">
    <div class="card">
      <div class="card-header">
        <div class="card-title">Đơn chờ duyệt</div>
        <a href="/admin/applications" class="btn btn-ghost btn-xs" style="color:var(--navy-800)">Tất cả <i data-lucide="arrow-right"></i></a>
      </div>
      <div class="card-body">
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
              <a href="/admin/applications/<?= $app['id'] ?>" class="btn btn-outline btn-xs">Xem xét</a>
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
        <div class="card-title">Thông báo gần đây</div>
        <a href="/admin/announcements/add" class="btn btn-outline btn-xs"><i data-lucide="plus"></i> Soạn</a>
      </div>
      <div class="card-body">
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
                <span style="font-size: .75rem;color:var(--slate-400)"><?= date('d/m/Y · H:i', strtotime($ann['published_at'])) ?></span>
              </div>
              <div style="font-size:.88rem;font-weight:700;color:var(--slate-900)"><?= htmlspecialchars($ann['title']) ?></div>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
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

      Số ca viên theo bè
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
