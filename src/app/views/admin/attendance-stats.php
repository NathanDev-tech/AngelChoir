<div class="page-header">
  <div class="page-header-left">
    <h1>Thống kê chuyên cần</h1>
    <p>Tổng hợp tỷ lệ tham gia của <?= count($members) ?> ca viên đang hoạt động</p>
  </div>
  <div class="page-header-actions">
    <a href="/admin/events?period=today&mode=attendance" class="btn btn-outline btn-sm"><i data-lucide="calendar-days"></i> Chọn buổi để điểm danh</a>
  </div>
</div>

<div class="tools-panel">
  <form class="tool-row">
    <input class="form-control" type="month" name="month" aria-label="Tháng thống kê" value="<?= htmlspecialchars($month) ?>"/>
    <button class="btn btn-primary">Xem tháng</button>
    <?php if ($month): ?><a href="/admin/attendance/stats" class="btn btn-ghost">Tất cả</a><?php endif; ?>
  </form>
  <div class="tool-row">
    <input type="search" class="form-control member-search" id="statSearch" aria-label="Tìm ca viên" placeholder="Tìm ca viên…"/>
    <select class="form-control" id="statPart" aria-label="Bè hát">
      <option value="">Tất cả bè</option>
      <?php foreach (['Soprano','Alto','Tenor','Bass','Chưa xếp'] as $vp): ?>
        <option><?= $vp ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <span id="statsCount" role="status" class="text-sm text-muted"></span>
</div>
<div class="stats-list">
  <div class="table-wrap">
    <table class="data-table" id="statsTable">
      <thead>
        <tr>
          <th>Ca viên</th>
          <th>Bè hát</th>
          <th style="color:#16A34A">Có mặt</th>
          <th style="color:#C68B2C">Vắng phép</th>
          <th style="color:#DC2626">Không phép</th>
          <th>Tổng buổi</th>
          <th style="min-width:180px">Tỷ lệ chuyên cần</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $vpB  = ['Soprano'=>'badge-soprano','Alto'=>'badge-alto','Tenor'=>'badge-tenor','Bass'=>'badge-bass','Chưa xếp'=>'badge-gray'];
      $vpAv = ['Soprano'=>'vp-soprano','Alto'=>'vp-alto','Tenor'=>'vp-tenor','Bass'=>'vp-bass'];
      foreach ($members as $m):
        $s = $stats[$m['id']] ?? ['present'=>0,'excused'=>0,'absent'=>0,'total'=>0];
        $rate = $s['total'] > 0 ? (int) round($s['present'] / $s['total'] * 100) : null;
        $rateColor = $rate === null ? 'var(--slate-300)' : ($rate >= 80 ? '#16A34A' : ($rate >= 60 ? '#C68B2C' : '#DC2626'));
      ?>
        <tr data-name="<?= htmlspecialchars(mb_strtolower($m['name'])) ?>" data-part="<?= htmlspecialchars($m['voice_part'] ?? '') ?>">
          <td>
            <div style="display:flex;align-items:center;gap:.7rem">
              <div class="member-avatar <?= $vpAv[$m['voice_part']] ?? '' ?>"><?= mb_strtoupper(mb_substr($m['name'], 0, 1)) ?></div>
              <a href="/admin/members/<?= $m['id'] ?>" style="font-weight:600;color:var(--navy-900)"><?= htmlspecialchars($m['name']) ?></a>
            </div>
          </td>
          <td><span class="badge <?= $vpB[$m['voice_part']] ?? 'badge-gray' ?>"><?= htmlspecialchars($m['voice_part'] ?? '—') ?></span></td>
          <td style="font-weight:700;color:#16A34A" data-label="Có mặt" class="tabular-nums"><?= $s['present'] ?></td>
          <td style="color:#C68B2C;font-weight:600" data-label="Có phép" class="tabular-nums"><?= $s['excused'] ?></td>
          <td style="color:#DC2626;font-weight:600" data-label="Không phép" class="tabular-nums"><?= $s['absent'] ?></td>
          <td style="color:var(--slate-600)" data-label="Tổng" class="tabular-nums"><?= $s['total'] ?></td>
          <td>
            <?php if ($rate !== null): ?>
              <div style="display:flex;align-items:center;gap:.65rem">
                <div class="progress-bar" style="flex:1">
                  <div class="progress-fill <?= $rate >= 80 ? 'green' : ($rate >= 60 ? 'gold' : 'red') ?>" style="width:<?= $rate ?>%"></div>
                </div>
                <span style="font-size: .875rem;font-weight:800;color:<?= $rateColor ?>;min-width:38px;text-align:right" class="tabular-nums"><?= $rate ?>%</span>
              </div>
            <?php else: ?>
              <span style="color:var(--slate-400);font-size: .875rem">Chưa có dữ liệu</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function filterStats() {
  const q = document.getElementById('statSearch').value;
  const p = document.getElementById('statPart').value;
  document.querySelectorAll('#statsTable tbody tr').forEach(r => {
    const okQ = !q || searchKey(r.dataset.name).includes(searchKey(q));
    const okP = !p || r.dataset.part === p;
    r.hidden = !(okQ && okP);
  });
  const visible = document.querySelectorAll('#statsTable tbody tr:not([hidden])');
  document.getElementById('statsCount').textContent = visible.length + ' ca viên phù hợp';
}
filterStats();
document.getElementById('statSearch')?.addEventListener('input', filterStats);
document.getElementById('statPart')?.addEventListener('change', filterStats);
</script>
