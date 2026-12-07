<style>
.bulk-floating-bar {
  display: none;
  position: fixed;
  bottom: 1.5rem;
  left: 50%;
  transform: translateX(-50%);
  background: var(--navy-950);
  color: #fff;
  padding: .75rem 1.25rem;
  border-radius: var(--radius-full);
  box-shadow: var(--shadow-lg);
  border: 1px solid rgba(244, 190, 94, .3);
  align-items: center;
  gap: .65rem;
  z-index: 400;
  font-size: .84rem;
  flex-wrap: wrap;
  max-width: calc(100vw - 2rem);
}
</style>

<div class="page-header">
  <div class="page-header-left">
    <h1>Ca viên &amp; Phân bè</h1>
    <p>Tổng <?= (int)$paging['total'] ?> hồ sơ · <?= $archived ? 'Đang xem mục Đã xóa' : 'Đang hoạt động' ?></p>
  </div>
  <div class="page-header-actions">
    <?php if (!$archived): ?>
      <a href="/admin/members/add" class="btn btn-primary"><i data-lucide="user-plus"></i> Thêm ca viên</a>
    <?php else: ?>
      <a href="/admin/members" class="btn btn-outline"><i data-lucide="arrow-left"></i> Danh sách hoạt động</a>
    <?php endif; ?>
  </div>
</div>

<?php if (!empty($_GET['deleted'])): ?>
  <div class="alert alert-success"><i data-lucide="check-circle-2"></i> Đã chuyển hồ sơ ca viên vào mục Đã xóa.</div>
<?php endif; ?>

<!-- Toolbar -->
<div class="card" style="margin-bottom:1.25rem">
  <div class="card-body" style="padding:.9rem 1.25rem">
    <form method="GET" style="display:flex;flex-wrap:wrap;gap:.65rem;align-items:center">
      <div style="position:relative;flex:1;min-width:210px">
        <i data-lucide="search" style="position:absolute;left:.8rem;top:50%;transform:translateY(-50%);width:15px;height:15px;color:var(--slate-400);pointer-events:none"></i>
        <input class="form-control" style="padding-left:2.35rem" name="search" placeholder="Tìm tên, tên Thánh, SĐT, bổn phận…" value="<?= htmlspecialchars($filters['search'] ?? '') ?>"/>
      </div>
      <select class="form-control" name="voice_part" style="width:auto">
        <option value="">Tất cả bè</option>
        <?php foreach (['Soprano','Alto','Tenor','Bass','Chưa xếp'] as $vp): ?>
          <option value="<?= $vp ?>" <?= ($filters['voice_part'] ?? '') === $vp ? 'selected' : '' ?>><?= $vp ?></option>
        <?php endforeach; ?>
      </select>
      <select class="form-control" name="roster_status" style="width:auto">
        <option value="">Tất cả trạng thái</option>
        <?php foreach (['Hoạt động','Tạm nghỉ','Nghỉ hẳn'] as $rs): ?>
          <option value="<?= $rs ?>" <?= ($filters['roster_status'] ?? '') === $rs ? 'selected' : '' ?>><?= $rs ?></option>
        <?php endforeach; ?>
      </select>
      <label style="display:flex;align-items:center;gap:.45rem;font-size:.82rem;color:var(--slate-600);cursor:pointer;padding:.25rem .5rem">
        <input type="checkbox" name="archived" value="1" <?= !empty($archived) ? 'checked' : '' ?> style="accent-color:var(--navy-800);width:15px;height:15px"> Đã xóa
      </label>
      <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="filter"></i> Lọc</button>
      <?php if (!empty($filters['search']) || !empty($filters['voice_part']) || !empty($filters['roster_status']) || $archived): ?>
        <a href="/admin/members" class="btn btn-outline btn-sm"><i data-lucide="rotate-ccw"></i> Đặt lại</a>
      <?php endif; ?>
    </form>
  </div>
</div>

<!-- Bulk bar -->
<div id="bulkBar" class="bulk-floating-bar">
  <span id="bulkCount" style="font-weight:700;color:var(--gold-400);padding:0 .35rem">0 đã chọn</span>
  <?php if (!$archived): ?>
    <button type="button" class="btn btn-glass btn-xs" onclick="openStatusModal()"><i data-lucide="tag"></i> Đổi trạng thái</button>
    <button type="button" class="btn btn-glass btn-xs" onclick="bulkAction('archive')"><i data-lucide="trash-2"></i> Xóa</button>
  <?php else: ?>
    <button type="button" class="btn btn-glass btn-xs" onclick="bulkAction('restore')"><i data-lucide="rotate-ccw"></i> Khôi phục</button>
  <?php endif; ?>
  <button type="button" class="btn btn-glass btn-xs" onclick="clearSelection()" aria-label="Bỏ chọn"><i data-lucide="x"></i></button>
</div>

<!-- Status Modal -->
<div id="statusModal" class="modal-overlay" style="display:none">
  <div class="modal-box" style="max-width:400px">
    <div class="modal-header">
      <div class="modal-title">Đổi trạng thái ca viên</div>
      <button type="button" class="modal-close" onclick="closeStatusModal()"><i data-lucide="x" style="width:16px;height:16px"></i></button>
    </div>
    <div class="modal-body">
      <p style="font-size:.85rem;color:var(--slate-600);margin-bottom:1rem">
        Áp dụng trạng thái mới cho <strong id="modalSelCount">0</strong> hồ sơ đã chọn:
      </p>
      <div class="form-group" style="margin-bottom:0">
        <label class="form-label">Trạng thái mới</label>
        <select id="modalStatusSelect" class="form-control">
          <option value="Hoạt động">Hoạt động</option>
          <option value="Tạm nghỉ">Tạm nghỉ</option>
          <option value="Nghỉ hẳn">Nghỉ hẳn</option>
        </select>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline btn-sm" onclick="closeStatusModal()">Hủy</button>
      <button type="button" class="btn btn-primary btn-sm" onclick="submitStatusModal()"><i data-lucide="check"></i> Cập nhật</button>
    </div>
  </div>
</div>

<?php if (empty($members)): ?>
  <div class="empty-state">
    <div class="empty-icon"><i data-lucide="users"></i></div>
    <h4>Không có hồ sơ ca viên nào</h4>
    <p>Thử thay đổi bộ lọc tìm kiếm hoặc thêm ca viên mới.</p>
    <?php if (!$archived): ?>
      <a href="/admin/members/add" class="btn btn-primary btn-sm" style="margin-top:1rem"><i data-lucide="user-plus"></i> Thêm ca viên</a>
    <?php endif; ?>
  </div>
<?php else: ?>
<div class="card">
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th style="width:42px"><input type="checkbox" id="selectAll" style="accent-color:var(--navy-800);width:15px;height:15px"/></th>
          <th>Ca viên</th>
          <th>Bè hát</th>
          <th>Lớp</th>
          <th>Bổn phận</th>
          <th>Trạng thái</th>
          <th>SĐT</th>
          <th class="col-actions">Thao tác</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $vpBadge = ['Soprano'=>'badge-soprano','Alto'=>'badge-alto','Tenor'=>'badge-tenor','Bass'=>'badge-bass','Chưa xếp'=>'badge-gray'];
      $vpAv    = ['Soprano'=>'vp-soprano','Alto'=>'vp-alto','Tenor'=>'vp-tenor','Bass'=>'vp-bass'];
      $rsBadge = ['Hoạt động'=>'badge-green','Tạm nghỉ'=>'badge-yellow','Nghỉ hẳn'=>'badge-red'];
      foreach ($members as $m):
      ?>
        <tr>
          <td><input type="checkbox" class="row-cb" value="<?= $m['id'] ?>" style="accent-color:var(--navy-800);width:15px;height:15px"/></td>
          <td>
            <div style="display:flex;align-items:center;gap:.7rem">
              <div class="member-avatar <?= $vpAv[$m['voice_part']] ?? '' ?>"><?= mb_strtoupper(mb_substr($m['name'], 0, 1)) ?></div>
              <div>
                <div class="col-name">
                  <a href="/admin/members/<?= $m['id'] ?>" style="color:var(--navy-900);text-decoration:none"><?= htmlspecialchars($m['name']) ?></a>
                </div>
                <?php if ($m['saint_name']): ?>
                  <div style="font-size:.74rem;color:var(--slate-400)"><?= htmlspecialchars($m['saint_name']) ?></div>
                <?php endif; ?>
              </div>
            </div>
          </td>
          <td><span class="badge <?= $vpBadge[$m['voice_part']] ?? 'badge-gray' ?>"><?= htmlspecialchars($m['voice_part'] ?: '—') ?></span></td>
          <td style="font-size:.825rem;color:var(--slate-600)"><?= htmlspecialchars($m['member_class'] ?: '—') ?></td>
          <td style="font-size:.825rem;color:var(--slate-600)"><?= htmlspecialchars($m['duty'] ?: '—') ?></td>
          <td>
            <?php if ($m['roster_status']): ?>
              <span class="badge <?= $rsBadge[$m['roster_status']] ?? 'badge-gray' ?>"><?= htmlspecialchars($m['roster_status']) ?></span>
            <?php else: ?>
              <span style="color:var(--slate-300)">—</span>
            <?php endif; ?>
          </td>
          <td style="font-size:.825rem;color:var(--slate-600)" class="tabular-nums"><?= htmlspecialchars($m['phone'] ?: '—') ?></td>
          <td class="col-actions">
            <div style="display:flex;gap:.375rem;justify-content:flex-end">
              <a href="/admin/members/<?= $m['id'] ?>" class="btn btn-outline btn-xs" data-tip="Chỉnh sửa"><i data-lucide="pencil"></i></a>
              <?php if (!$m['archived_at']): ?>
                <button type="button" class="btn btn-danger btn-xs" data-tip="Xóa" onclick="singleAction('archive','<?= $m['id'] ?>','<?= htmlspecialchars(addslashes($m['name'])) ?>',this)"><i data-lucide="trash-2"></i></button>
              <?php else: ?>
                <button type="button" class="btn btn-outline btn-xs" data-tip="Khôi phục" onclick="singleAction('restore','<?= $m['id'] ?>','<?= htmlspecialchars(addslashes($m['name'])) ?>',this)"><i data-lucide="rotate-ccw"></i></button>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if ($paging['total'] > 0): ?>
    <div class="card-footer" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem">
      <span style="font-size:.8rem;color:var(--slate-500)">Hiển thị <?= count($members) ?> / <?= $paging['total'] ?> hồ sơ</span>
      <?php if ($paging['pages'] > 1): ?>
        <div class="pagination">
          <?php for ($p = 1; $p <= $paging['pages']; $p++): ?>
            <a href="?page=<?= $p ?>&<?= http_build_query(array_filter(['search'=>$filters['search']??'','voice_part'=>$filters['voice_part']??'','roster_status'=>$filters['roster_status']??'','archived'=>$archived?1:0])) ?>" class="page-btn <?= $p === $paging['page'] ? 'active' : '' ?>"><?= $p ?></a>
          <?php endfor; ?>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<script>
const selectAll = document.getElementById('selectAll');
const bar = document.getElementById('bulkBar');
const getSelectedIds = () => [...document.querySelectorAll('.row-cb:checked')].map(c => c.value);

const updateBar = () => {
  const s = getSelectedIds();
  bar.style.display = s.length ? 'flex' : 'none';
  document.getElementById('bulkCount').textContent = s.length + ' đã chọn';
  lucide.createIcons();
};

selectAll?.addEventListener('change', e => {
  document.querySelectorAll('.row-cb').forEach(c => c.checked = e.target.checked);
  updateBar();
});
document.querySelectorAll('.row-cb').forEach(c => c.addEventListener('change', updateBar));

function clearSelection() {
  document.querySelectorAll('.row-cb').forEach(c => c.checked = false);
  if (selectAll) selectAll.checked = false;
  updateBar();
}

async function bulkAction(action) {
  const ids = getSelectedIds();
  if (!ids.length) return;
  if (!confirm(`${action === 'archive' ? 'Xóa' : 'Khôi phục'} ${ids.length} hồ sơ đã chọn?`)) return;
  const d = await adminFetch('/admin/members/manage', { method: 'POST', body: JSON.stringify({ ids, action }) });
  if (d.success) { showToast(d.message, 'success'); setTimeout(() => location.reload(), 550); }
  else showToast(d.message, 'error');
}

async function singleAction(action, id, name, btn) {
  if (!confirm(`${action === 'archive' ? 'Xóa' : 'Khôi phục'} hồ sơ "${name}"?`)) return;
  btn.disabled = true;
  const d = await adminFetch('/admin/members/manage', { method: 'POST', body: JSON.stringify({ ids: [id], action }) });
  if (d.success) { showToast(d.message, 'success'); setTimeout(() => location.reload(), 550); }
  else { showToast(d.message, 'error'); btn.disabled = false; }
}

function openStatusModal() {
  const ids = getSelectedIds();
  if (!ids.length) return;
  document.getElementById('modalSelCount').textContent = ids.length;
  document.getElementById('statusModal').style.display = 'flex';
  lucide.createIcons();
}
function closeStatusModal() {
  document.getElementById('statusModal').style.display = 'none';
}
async function submitStatusModal() {
  const ids = getSelectedIds();
  const status = document.getElementById('modalStatusSelect').value;
  if (!ids.length || !status) return;
  const d = await adminFetch('/admin/members/manage', { method: 'POST', body: JSON.stringify({ ids, action: 'status', status }) });
  closeStatusModal();
  if (d.success) { showToast(d.message, 'success'); setTimeout(() => location.reload(), 550); }
  else showToast(d.message, 'error');
}
</script>
