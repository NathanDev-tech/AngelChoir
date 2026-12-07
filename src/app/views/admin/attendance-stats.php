<div class="page-header">
  <div class="page-header-left">
    <h1>Thống kê chuyên cần</h1>
    <p>Tổng hợp tỷ lệ tham gia của <?= count($members) ?> ca viên đang hoạt động</p>
  </div>
  <div class="page-header-actions">
    <a href="/admin/events" class="btn btn-outline btn-sm"><i data-lucide="calendar-days"></i> Chọn buổi để điểm danh</a>
  </div>
</div>

<div class="card" style="margin-bottom:1.25rem">
  <div class="card-body" style="padding:.9rem 1.25rem">
    <div style="display:flex;flex-wrap:wrap;gap:.75rem;align-items:center">
      <div style="position:relative;flex:1;min-width:200px">
        <i data-lucide="search" style="position:absolute;left:.8rem;top:50%;transform:translateY(-50%);width:15px;height:15px;color:var(--slate-400);pointer-events:none"></i>
        <input class="form-control" id="statSearch" style="padding-left:2.35rem" placeholder="Tìm theo tên ca viên…"/>
      </div>
      <select class="form-control" id="statPart" style="width:auto">
        <option value="">Tất cả bè</option>
        <?php foreach (['Soprano','Alto','Tenor','Bass','Chưa xếp'] as $vp): ?>
          <option value="<?= $vp ?>"><?= $vp ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="data-table" id="statsTable">
      <thead>
        <tr>
          <th>Ca viên</th>
          <th>Bè hát</th>
          <th style="color:#16A34A">Có mặt</th>
          <th style="color:#C68B2C">Vắng phép</th>
          <th style="color:#DC2626">Vắng KP</th>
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
          <td style="font-weight:700;color:#16A34A" class="tabular-nums"><?= $s['present'] ?></td>
          <td style="color:#C68B2C;font-weight:600" class="tabular-nums"><?= $s['excused'] ?></td>
          <td style="color:#DC2626;font-weight:600" class="tabular-nums"><?= $s['absent'] ?></td>
          <td style="color:var(--slate-600)" class="tabular-nums"><?= $s['total'] ?></td>
          <td>
            <?php if ($rate !== null): ?>
              <div style="display:flex;align-items:center;gap:.65rem">
                <div class="progress-bar" style="flex:1">
                  <div class="progress-fill <?= $rate >= 80 ? 'green' : ($rate >= 60 ? 'gold' : 'red') ?>" style="width:<?= $rate ?>%"></div>
                </div>
                <span style="font-size:.82rem;font-weight:800;color:<?= $rateColor ?>;min-width:38px;text-align:right" class="tabular-nums"><?= $rate ?>%</span>
              </div>
            <?php else: ?>
              <span style="color:var(--slate-400);font-size:.8rem">Chưa có dữ liệu</span>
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
  const q = document.getElementById('statSearch').value.trim().toLowerCase();
  const p = document.getElementById('statPart').value;
  document.querySelectorAll('#statsTable tbody tr').forEach(r => {
    const okQ = !q || r.dataset.name.includes(q);
    const okP = !p || r.dataset.part === p;
    r.style.display = (okQ && okP) ? '' : 'none';
  });
}
document.getElementById('statSearch')?.addEventListener('input', filterStats);
document.getElementById('statPart')?.addEventListener('change', filterStats);
</script>
