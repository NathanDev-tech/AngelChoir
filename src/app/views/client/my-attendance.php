<style>
.att-wrap { max-width: 860px; margin: 0 auto; padding: 2.25rem 1.5rem 3.5rem; }
.att-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: 1.75rem;
  flex-wrap: wrap;
}
.att-header h1 {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: 2.05rem;
  font-weight: 700;
  color: var(--navy-900);
  display: flex;
  align-items: center;
  gap: .8rem;
}
.att-header h1 .hi {
  width: 46px; height: 46px;
  background: #ECFDF5;
  border: 1px solid #BBF7D0;
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  color: #047857;
}
.att-header h1 .hi svg { width: 22px; height: 22px; }

.kpi-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
.kpi-card {
  background: #fff;
  border: 1px solid var(--ivory-200);
  border-radius: var(--radius-lg);
  padding: 1.25rem 1rem;
  display: flex;
  align-items: center;
  gap: .85rem;
  box-shadow: var(--shadow-sm);
}
.kpi-card .kpi-ic {
  width: 42px; height: 42px;
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}
.kpi-card .kpi-ic svg { width: 20px; height: 20px; }
.kpi-card .kpi-num { font-size: 1.6rem; font-weight: 800; line-height: 1.05; font-variant-numeric: tabular-nums; }
.kpi-card .kpi-label { font-size: .72rem; color: var(--slate-500); font-weight: 600; text-transform: uppercase; letter-spacing: .04em; margin-top: .2rem; }

.rate-card {
  background: #fff;
  border: 1px solid var(--ivory-200);
  border-radius: var(--radius-lg);
  padding: 1.25rem 1.5rem;
  margin-bottom: 1.5rem;
  box-shadow: var(--shadow-sm);
}
.att-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: 1rem;
  flex-wrap: wrap;
}
.att-row {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: .95rem 1.25rem;
  background: #fff;
  border: 1px solid var(--ivory-200);
  border-radius: var(--radius-lg);
  margin-bottom: .65rem;
  box-shadow: var(--shadow-xs);
  transition: box-shadow var(--dur-fast), transform var(--dur-fast);
}
.att-row:hover { box-shadow: var(--shadow-sm); }
.att-row-date {
  min-width: 52px;
  padding: .45rem .4rem;
  border-radius: 10px;
  background: var(--ivory-100);
  border: 1px solid var(--ivory-200);
  text-align: center;
  flex-shrink: 0;
}
.att-row-date strong { display: block; font-size: 1.15rem; font-weight: 800; color: var(--navy-900); line-height: 1.05; font-variant-numeric: tabular-nums; }
.att-row-date span { display: block; font-size: .62rem; font-weight: 700; color: var(--slate-500); text-transform: uppercase; }
.att-row-info { flex: 1; min-width: 0; }
.att-row-info h4 { font-size: .925rem; font-weight: 700; color: var(--slate-900); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.att-row-info span { font-size: .78rem; color: var(--slate-500); display: flex; align-items: center; gap: .35rem; margin-top: 2px; flex-wrap: wrap; }
.att-row-info span svg { width: 12px; height: 12px; }
.att-row-note {
  font-size: .78rem;
  color: var(--slate-600);
  background: var(--ivory-50);
  border: 1px solid var(--ivory-200);
  padding: .3rem .65rem;
  border-radius: var(--radius);
  max-width: 220px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
@media (max-width: 720px) {
  .kpi-row { grid-template-columns: repeat(2, 1fr); }
  .att-row { flex-wrap: wrap; }
  .att-row-note { max-width: 100%; order: 4; width: 100%; }
}
</style>

<div class="att-wrap">
  <div class="att-header">
    <h1>
      <div class="hi"><i data-lucide="check-circle-2"></i></div>
      Chuyên cần của tôi
    </h1>
    <a href="/lich" class="btn btn-outline btn-sm"><i data-lucide="calendar-days"></i> Xem lịch ca đoàn</a>
  </div>

  <?php
  $rate          = $total > 0 ? (int) round($present_count / $total * 100) : 0;
  $excused_count = count(array_filter($rows, fn($r) => $r['status'] === 'excused'));
  $absent_count  = count(array_filter($rows, fn($r) => $r['status'] === 'absent'));
  $rateColor     = $rate >= 80 ? '#16A34A' : ($rate >= 60 ? '#C68B2C' : '#DC2626');
  $rateText      = $rate >= 80 ? 'Tích cực tham gia' : ($rate >= 60 ? 'Cần cố gắng thêm' : 'Cần cải thiện chuyên cần');
  ?>

  <!-- KPI -->
  <div class="kpi-row">
    <div class="kpi-card">
      <div class="kpi-ic" style="background:#ECFDF5;color:#16A34A"><i data-lucide="check-circle-2"></i></div>
      <div>
        <div class="kpi-num" style="color:#16A34A"><?= $present_count ?></div>
        <div class="kpi-label">Có mặt</div>
      </div>
    </div>
    <div class="kpi-card">
      <div class="kpi-ic" style="background:#FFFBEB;color:#C68B2C"><i data-lucide="clock"></i></div>
      <div>
        <div class="kpi-num" style="color:#C68B2C"><?= $excused_count ?></div>
        <div class="kpi-label">Vắng có phép</div>
      </div>
    </div>
    <div class="kpi-card">
      <div class="kpi-ic" style="background:#FEF2F2;color:#DC2626"><i data-lucide="x-circle"></i></div>
      <div>
        <div class="kpi-num" style="color:#DC2626"><?= $absent_count ?></div>
        <div class="kpi-label">Vắng không phép</div>
      </div>
    </div>
    <div class="kpi-card">
      <div class="kpi-ic" style="background:var(--navy-50);color:var(--navy-800)"><i data-lucide="bar-chart-3"></i></div>
      <div>
        <div class="kpi-num" style="color:<?= $rateColor ?>"><?= $rate ?>%</div>
        <div class="kpi-label">Tỷ lệ chuyên cần</div>
      </div>
    </div>
  </div>

  <?php if ($total > 0): ?>
    <div class="rate-card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.65rem;flex-wrap:wrap;gap:.5rem">
        <span style="font-size:.85rem;font-weight:600;color:var(--slate-700)">
          Có mặt <strong class="tabular-nums"><?= $present_count ?> / <?= $total ?></strong> buổi sinh hoạt ·
          <span style="color:<?= $rateColor ?>"><?= $rateText ?></span>
        </span>
        <span style="font-size:.95rem;font-weight:800;color:<?= $rateColor ?>" class="tabular-nums"><?= $rate ?>%</span>
      </div>
      <div class="progress-bar">
        <div class="progress-fill <?= $rate >= 80 ? 'green' : ($rate >= 60 ? 'gold' : 'red') ?>" style="width:<?= $rate ?>%"></div>
      </div>
    </div>
  <?php endif; ?>

  <?php if (empty($rows)): ?>
    <div class="empty-state">
      <div class="empty-icon"><i data-lucide="clipboard-x"></i></div>
      <h4>Chưa có dữ liệu điểm danh</h4>
      <p>Ban Điều Hành cần liên kết tài khoản của bạn với hồ sơ ca viên để hiển thị lịch sử chuyên cần.</p>
    </div>
  <?php else: ?>
    <div class="att-toolbar">
      <div class="pill-tabs" role="tablist" aria-label="Lọc trạng thái điểm danh">
        <button type="button" class="pill-tab active" data-st="all">Tất cả (<?= $total ?>)</button>
        <button type="button" class="pill-tab" data-st="present">Có mặt (<?= $present_count ?>)</button>
        <button type="button" class="pill-tab" data-st="excused">Vắng phép (<?= $excused_count ?>)</button>
        <button type="button" class="pill-tab" data-st="absent">Vắng KP (<?= $absent_count ?>)</button>
      </div>
    </div>

    <div id="attList">
      <?php
      $stMap = [
        'present' => ['badge-green',  'check-circle-2', 'Có mặt'],
        'excused' => ['badge-yellow', 'clock',          'Vắng có phép'],
        'absent'  => ['badge-red',    'x-circle',       'Vắng không phép'],
      ];
      foreach ($rows as $row):
        [$badgeClass, $stIcon, $stLabel] = $stMap[$row['status']] ?? ['badge-gray', 'help-circle', $row['status']];
        $dt = (new DateTimeImmutable($row['event_starts_at']))->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'));
      ?>
        <div class="att-row" data-status="<?= htmlspecialchars($row['status']) ?>">
          <div class="att-row-date">
            <strong><?= $dt->format('d') ?></strong>
            <span>Th<?= $dt->format('m') ?></span>
          </div>
          <div class="att-row-info">
            <h4><?= htmlspecialchars($row['event_title']) ?></h4>
            <span>
              <i data-lucide="clock"></i> <?= $dt->format('H:i · d/m/Y') ?>
              <span>·</span>
              <span><?= $row['event_kind'] === 'liturgy' ? 'Phụng vụ' : 'Tập hát' ?></span>
            </span>
          </div>
          <?php if ($row['note']): ?>
            <div class="att-row-note" title="<?= htmlspecialchars($row['note']) ?>">
              <?= htmlspecialchars($row['note']) ?>
            </div>
          <?php endif; ?>
          <div class="att-row-status">
            <span class="badge <?= $badgeClass ?>"><i data-lucide="<?= $stIcon ?>"></i> <?= $stLabel ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<script>
document.querySelectorAll('.att-toolbar .pill-tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.att-toolbar .pill-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    const st = tab.dataset.st;
    document.querySelectorAll('#attList .att-row').forEach(row => {
      row.style.display = (st === 'all' || row.dataset.status === st) ? '' : 'none';
    });
  });
});
</script>
