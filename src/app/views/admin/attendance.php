<style>
.att-summary-bar {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: .85rem;
  margin-bottom: 1.25rem;
}
.att-stat-pill {
  background: #fff;
  border: 1px solid var(--ivory-200);
  border-radius: var(--radius-lg);
  padding: .9rem 1.1rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  box-shadow: var(--shadow-xs);
}
.att-stat-pill span { font-size: .78rem; font-weight: 600; color: var(--slate-500); }
.att-stat-pill strong { font-size: 1.35rem; font-weight: 800; font-variant-numeric: tabular-nums; }

.seg-group {
  display: inline-flex;
  gap: .3rem;
  background: var(--ivory-50);
  padding: .25rem;
  border-radius: var(--radius);
  border: 1px solid var(--ivory-200);
}
.seg-btn {
  display: inline-flex;
  align-items: center;
  gap: .3rem;
  padding: .38rem .65rem;
  border-radius: 7px;
  font-size: .76rem;
  font-weight: 600;
  color: var(--slate-600);
  transition: all var(--dur-fast);
  cursor: pointer;
}
.seg-btn svg { width: 13px; height: 13px; }
.seg-btn:hover { background: #fff; color: var(--slate-900); }
.seg-btn.active[data-val="present"] { background: #16A34A; color: #fff; box-shadow: var(--shadow-xs); }
.seg-btn.active[data-val="excused"] { background: #D97706; color: #fff; box-shadow: var(--shadow-xs); }
.seg-btn.active[data-val="absent"]  { background: #DC2626; color: #fff; box-shadow: var(--shadow-xs); }

@media (max-width: 900px) {
  .att-summary-bar { grid-template-columns: repeat(2, 1fr); }
}
</style>

<div class="page-header">
  <div class="page-header-left">
    <h1>Điểm danh buổi sinh hoạt</h1>
    <p><?= htmlspecialchars($event['title']) ?> · <?= (new DateTimeImmutable($event['starts_at']))->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'))->format('d/m/Y · H:i') ?></p>
  </div>
  <div class="page-header-actions">
    <a href="/admin/events/<?= $event['id'] ?>" class="btn btn-outline"><i data-lucide="arrow-left"></i> Chi tiết lịch</a>
    <button type="button" class="btn btn-primary" id="saveBtn" onclick="saveAttendance()">
      <i data-lucide="save"></i> Lưu điểm danh (<span id="dirtyBadge">0</span>)
    </button>
  </div>
</div>

<div class="att-summary-bar">
  <div class="att-stat-pill"><span>Có mặt</span><strong id="cntPresent" style="color:#16A34A">0</strong></div>
  <div class="att-stat-pill"><span>Vắng có phép</span><strong id="cntExcused" style="color:#C68B2C">0</strong></div>
  <div class="att-stat-pill"><span>Vắng không phép</span><strong id="cntAbsent" style="color:#DC2626">0</strong></div>
  <div class="att-stat-pill"><span>Chưa điểm danh</span><strong id="cntUnset" style="color:var(--slate-400)">0</strong></div>
</div>

<div class="card" style="margin-bottom:1.25rem">
  <div class="card-body" style="padding:.9rem 1.25rem">
    <div style="display:flex;flex-wrap:wrap;gap:.75rem;align-items:center">
      <div style="position:relative;flex:1;min-width:190px">
        <i data-lucide="search" style="position:absolute;left:.8rem;top:50%;transform:translateY(-50%);width:15px;height:15px;color:var(--slate-400);pointer-events:none"></i>
        <input class="form-control" id="searchMember" style="padding-left:2.35rem" placeholder="Tìm nhanh tên ca viên…"/>
      </div>
      <select class="form-control" id="filterPart" style="width:auto">
        <option value="">Tất cả bè</option>
        <?php foreach (['Soprano','Alto','Tenor','Bass','Chưa xếp'] as $vp): ?>
          <option value="<?= $vp ?>"><?= $vp ?></option>
        <?php endforeach; ?>
      </select>
      <div style="display:flex;align-items:center;gap:.45rem;flex-wrap:wrap">
        <select class="form-control" id="bulkStatus" style="width:auto">
          <option value="present">Có mặt</option>
          <option value="excused">Vắng có phép</option>
          <option value="absent">Vắng không phép</option>
        </select>
        <button type="button" class="btn btn-outline btn-sm" onclick="applyBulk()"><i data-lucide="zap"></i> Áp dụng mục đã chọn</button>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="data-table" id="attTable">
      <thead>
        <tr>
          <th style="width:42px"><input type="checkbox" id="selectAll" style="accent-color:var(--navy-800);width:15px;height:15px"/></th>
          <th>Ca viên</th>
          <th>Bè hát</th>
          <th>Trạng thái điểm danh</th>
          <th>Ghi chú</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $vpB = ['Soprano'=>'badge-soprano','Alto'=>'badge-alto','Tenor'=>'badge-tenor','Bass'=>'badge-bass','Chưa xếp'=>'badge-gray'];
      $vpAv = ['Soprano'=>'vp-soprano','Alto'=>'vp-alto','Tenor'=>'vp-tenor','Bass'=>'vp-bass'];
      foreach ($members as $m):
        $row = $rows_map[$m['id']] ?? ['status'=>'','note'=>''];
        $st  = $row['status'] ?? '';
      ?>
        <tr data-id="<?= $m['id'] ?>" data-part="<?= htmlspecialchars($m['voice_part'] ?? '') ?>" data-name="<?= htmlspecialchars(mb_strtolower($m['name'])) ?>">
          <td><input type="checkbox" class="row-cb" style="accent-color:var(--navy-800);width:15px;height:15px"/></td>
          <td>
            <div style="display:flex;align-items:center;gap:.7rem">
              <div class="member-avatar <?= $vpAv[$m['voice_part']] ?? '' ?>"><?= mb_strtoupper(mb_substr($m['name'], 0, 1)) ?></div>
              <span style="font-weight:600;color:var(--slate-900)"><?= htmlspecialchars($m['name']) ?></span>
            </div>
          </td>
          <td><span class="badge <?= $vpB[$m['voice_part']] ?? 'badge-gray' ?>"><?= htmlspecialchars($m['voice_part'] ?? '—') ?></span></td>
          <td>
            <input type="hidden" class="status-val" value="<?= htmlspecialchars($st) ?>"/>
            <div class="seg-group" role="group" aria-label="Trạng thái <?= htmlspecialchars($m['name']) ?>">
              <button type="button" class="seg-btn <?= $st==='present'?'active':'' ?>" data-val="present" onclick="setRowStatus('<?= $m['id'] ?>', 'present')">
                <i data-lucide="check"></i> Có mặt
              </button>
              <button type="button" class="seg-btn <?= $st==='excused'?'active':'' ?>" data-val="excused" onclick="setRowStatus('<?= $m['id'] ?>', 'excused')">
                <i data-lucide="clock"></i> Có phép
              </button>
              <button type="button" class="seg-btn <?= $st==='absent'?'active':'' ?>" data-val="absent" onclick="setRowStatus('<?= $m['id'] ?>', 'absent')">
                <i data-lucide="x"></i> Vắng KP
              </button>
            </div>
          </td>
          <td>
            <input type="text" class="form-control note-inp" style="padding:.42rem .75rem;min-width:170px"
                   data-id="<?= $m['id'] ?>" maxlength="1000"
                   value="<?= htmlspecialchars($row['note'] ?? '') ?>" placeholder="Ghi chú…"/>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
const eventId = '<?= $event['id'] ?>';
let version = <?= (int)$version ?>;
let dirty = new Set();
let reqId = crypto.randomUUID();

function refreshCounts() {
  let present = 0, excused = 0, absent = 0, unset = 0;
  document.querySelectorAll('#attTable tbody tr').forEach(row => {
    const val = row.querySelector('.status-val').value;
    if (val === 'present') present++;
    else if (val === 'excused') excused++;
    else if (val === 'absent') absent++;
    else unset++;
  });
  document.getElementById('cntPresent').textContent = present;
  document.getElementById('cntExcused').textContent = excused;
  document.getElementById('cntAbsent').textContent  = absent;
  document.getElementById('cntUnset').textContent   = unset;
  document.getElementById('dirtyBadge').textContent = dirty.size;
}

function setRowStatus(id, val) {
  const row = document.querySelector(`tr[data-id="${id}"]`);
  if (!row) return;
  row.querySelector('.status-val').value = val;
  row.querySelectorAll('.seg-btn').forEach(b => b.classList.toggle('active', b.dataset.val === val));
  dirty.add(id);
  reqId = crypto.randomUUID();
  refreshCounts();
}

document.querySelectorAll('.note-inp').forEach(el => {
  el.addEventListener('input', () => {
    dirty.add(el.dataset.id);
    reqId = crypto.randomUUID();
    refreshCounts();
  });
});

function applyFilters() {
  const part = document.getElementById('filterPart').value;
  const q = document.getElementById('searchMember').value.trim().toLowerCase();
  document.querySelectorAll('#attTable tbody tr').forEach(row => {
    const okPart = !part || row.dataset.part === part;
    const okName = !q || row.dataset.name.includes(q);
    row.style.display = (okPart && okName) ? '' : 'none';
  });
}

document.getElementById('filterPart')?.addEventListener('change', applyFilters);
document.getElementById('searchMember')?.addEventListener('input', applyFilters);

document.getElementById('selectAll')?.addEventListener('change', e => {
  document.querySelectorAll('#attTable tbody tr').forEach(row => {
    if (row.style.display !== 'none') row.querySelector('.row-cb').checked = e.target.checked;
  });
});

function applyBulk() {
  const status = document.getElementById('bulkStatus').value;
  let count = 0;
  document.querySelectorAll('#attTable tbody tr').forEach(row => {
    if (row.style.display === 'none' || !row.querySelector('.row-cb')?.checked) return;
    setRowStatus(row.dataset.id, status);
    count++;
  });
  if (!count) showToast('Hãy tích chọn ít nhất 1 ca viên trước.', 'warning');
}

async function saveAttendance() {
  if (!dirty.size) { showToast('Chưa có thay đổi nào để lưu.', 'warning'); return; }
  const rows = [...dirty].map(id => {
    const row = document.querySelector(`tr[data-id="${id}"]`);
    return {
      member_id: id,
      status: row.querySelector('.status-val').value,
      note: row.querySelector('.note-inp').value
    };
  });
  if (rows.some(r => !r.status)) {
    showToast('Vui lòng chọn trạng thái điểm danh cho các ca viên vừa chỉnh sửa ghi chú.', 'error');
    return;
  }
  const btn = document.getElementById('saveBtn');
  btn.disabled = true;
  try {
    const d = await adminFetch('/admin/attendance/' + eventId + '/save', {
      method: 'POST',
      body: JSON.stringify({ version, request_id: reqId, rows })
    });
    if (d.success) {
      version = d.new_version;
      dirty.clear();
      refreshCounts();
      showToast('Đã lưu điểm danh thành công.', 'success');
    } else {
      showToast(d.message, 'error');
    }
  } finally {
    btn.disabled = false;
  }
}

refreshCounts();
</script>
