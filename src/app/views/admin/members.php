<div class="page-header">
  <div class="page-header-left">
    <h1>Danh sách ca viên</h1>
    <p>Tổng <?= (int)$paging['total'] ?> hồ sơ · <?= $archived ? 'Đang xem mục Đã xóa' : 'Sổ ca đoàn' ?></p>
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

<form method="get" class="tools-panel">
  <div class="tool-row">
    <input type="search" class="form-control member-search" name="search" aria-label="Tìm ca viên" placeholder="Tên, số điện thoại, lớp…" value="<?= htmlspecialchars($filters['search'] ?? '') ?>"/>
    <select class="form-control" name="voice_part" aria-label="Bè hát">
      <option value="">Tất cả bè</option>
      <?php foreach (['Soprano','Alto','Tenor','Bass','Chưa xếp'] as $vp): ?>
        <option <?= ($filters['voice_part'] ?? '') === $vp ? 'selected' : '' ?>><?= $vp ?></option>
      <?php endforeach; ?>
    </select>
    <select class="form-control" name="roster_status" aria-label="Trạng thái">
      <option value="">Trạng thái</option>
      <?php foreach (['Hoạt động','Tạm nghỉ','Nghỉ hẳn'] as $rs): ?>
        <option <?= ($filters['roster_status'] ?? '') === $rs ? 'selected' : '' ?>><?= $rs ?></option>
      <?php endforeach; ?>
    </select>
    <label><input type="checkbox" name="archived" value="1" <?= $archived ? 'checked' : '' ?>/> Đã xóa</label>
    <button class="btn btn-primary"><i data-lucide="search"></i> Tìm</button>
    <?php if (!empty($filters)): ?>
      <a href="/admin/members" class="btn btn-ghost">Đặt lại</a>
    <?php endif; ?>
  </div>
</form>

<!-- Bulk bar -->
<div id="bulkBar" class="bulk-floating-bar">
  <span id="bulkCount" style="font-weight:700;color:var(--gold-400);padding:0 .35rem">0 đã chọn</span>
  <?php if (!$archived): ?>
    <button type="button" class="btn btn-glass btn-xs" onclick="openStatusModal('voice')">Phân bè</button>
    <button type="button" class="btn btn-glass btn-xs" onclick="openStatusModal('status')">Trạng thái</button>
    <button type="button" class="btn btn-glass btn-xs" onclick="bulkAction('archive')">Xóa</button>
  <?php else: ?>
    <button type="button" class="btn btn-glass btn-xs" onclick="bulkAction('restore')"><i data-lucide="rotate-ccw"></i> Khôi phục</button>
  <?php endif; ?>
  <button type="button" class="btn btn-glass btn-xs" onclick="clearSelection()" aria-label="Bỏ chọn"><i data-lucide="x"></i></button>
</div>

<!-- Status Modal -->
<dialog id="statusModal" class="modal-overlay" aria-labelledby="bulkTitle">
  <div class="modal-box" style="max-width:400px">
    <div class="modal-header">
      <div class="modal-title" id="bulkTitle">Cập nhật ca viên</div>
      <button type="button" class="modal-close" aria-label="Đóng" onclick="closeStatusModal()"><i data-lucide="x" style="width:16px;height:16px"></i></button>
    </div>
    <div class="modal-body">
      <p style="font-size: .875rem;color:var(--slate-600);margin-bottom:1rem">
        Áp dụng cho <strong id="modalSelCount">0</strong> hồ sơ đã chọn.
      </p>
      <div class="form-group" style="margin-bottom:0">
        <label class="form-label" for="modalStatusSelect" id="bulkLabel">Trạng thái mới</label>
        <select id="modalStatusSelect" class="form-control"></select>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline btn-sm" onclick="closeStatusModal()">Hủy</button>
      <button type="button" class="btn btn-primary btn-sm" onclick="submitStatusModal()"><i data-lucide="check"></i> Cập nhật</button>
    </div>
  </div>
</dialog>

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
<div class="roster-list">
  <label class="select-page"><input type="checkbox" id="selectAll"/> Chọn cả trang (<?= count($members) ?>)</label>
  <div class="table-wrap">
    <table class="data-table member-table">
      <thead>
        <tr>
          <th aria-label="Chọn"></th>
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
          <td class="member-check"><label><input type="checkbox" aria-label="Chọn <?= htmlspecialchars($m['name']) ?>" class="row-cb" value="<?= $m['id'] ?>"/></label></td>
          <td class="member-name">
            <div style="display:flex;align-items:center;gap:.7rem">
              <div class="member-avatar <?= $vpAv[$m['voice_part']] ?? '' ?>"><?= mb_strtoupper(mb_substr($m['name'], 0, 1)) ?></div>
              <div>
                <div class="col-name">
                  <a href="/admin/members/<?= $m['id'] ?>" style="color:var(--navy-900);text-decoration:none"><?= htmlspecialchars($m['name']) ?></a>
                </div>
                <?php if ($m['saint_name']): ?>
                  <div style="font-size: .75rem;color:var(--slate-400)"><?= htmlspecialchars($m['saint_name']) ?></div>
                <?php endif; ?>
              </div>
            </div>
          </td>
          <td class="member-part"><span class="badge <?= $vpBadge[$m['voice_part']] ?? 'badge-gray' ?>"><?= htmlspecialchars($m['voice_part'] ?: '—') ?></span></td>
          <td class="member-group" data-label="Lớp"><?= htmlspecialchars($m['member_class'] ?: '—') ?></td>
          <td class="member-role" data-label="Bổn phận"><?= htmlspecialchars($m['duty'] ?: '—') ?></td>
          <td class="member-state">
            <?php if ($m['roster_status']): ?>
              <span class="badge <?= $rsBadge[$m['roster_status']] ?? 'badge-gray' ?>"><?= htmlspecialchars($m['roster_status']) ?></span>
            <?php else: ?>
              <span style="color:var(--slate-300)">—</span>
            <?php endif; ?>
          </td>
          <td class="member-phone tabular-nums">
            <?php if ($m['phone']): ?>
              <a href="tel:<?= preg_replace('/[^+0-9]/', '', $m['phone']) ?>"><i data-lucide="phone"></i><?= htmlspecialchars($m['phone']) ?></a>
            <?php else: ?>Chưa có SĐT<?php endif; ?>
          </td>
          <td class="col-actions">
            <div style="display:flex;gap:.375rem;justify-content:flex-end">
              <a href="/admin/members/<?= $m['id'] ?>" class="btn btn-outline btn-xs" aria-label="Chỉnh sửa"><i data-lucide="pencil"></i></a>
              <?php if (!$m['archived_at']): ?>
                <button type="button" class="btn btn-danger btn-xs" aria-label="Xóa" onclick="singleAction('archive','<?= $m['id'] ?>','<?= htmlspecialchars(addslashes($m['name'])) ?>',this)"><i data-lucide="trash-2"></i></button>
              <?php else: ?>
                <button type="button" class="btn btn-outline btn-xs" aria-label="Khôi phục" onclick="singleAction('restore','<?= $m['id'] ?>','<?= htmlspecialchars(addslashes($m['name'])) ?>',this)"><i data-lucide="rotate-ccw"></i></button>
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
      <span style="font-size: .875rem;color:var(--slate-500)">Hiển thị <?= count($members) ?> / <?= $paging['total'] ?> hồ sơ</span>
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
  const total = document.querySelectorAll('.row-cb').length;
  selectAll.checked = s.length === total;
  selectAll.indeterminate = s.length > 0 && s.length < total;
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

const bulkDialog = document.getElementById('statusModal');
const bulkSelect = document.getElementById('modalStatusSelect');
function openStatusModal(action) {
  const ids = getSelectedIds();
  if (!ids.length) return;
  const voice = action === 'voice';
  bulkDialog.dataset.action = action;
  document.getElementById('bulkTitle').textContent = voice ? 'Phân bè ca viên' : 'Đổi trạng thái';
  document.getElementById('bulkLabel').textContent = voice ? 'Bè hát mới' : 'Trạng thái mới';
  document.getElementById('modalSelCount').textContent = ids.length;
  const options = voice ? ['Soprano','Alto','Tenor','Bass','Chưa xếp'] : ['Hoạt động','Tạm nghỉ','Nghỉ hẳn'];
  bulkSelect.replaceChildren(new Option('Chọn…', ''), ...options.map(value => new Option(value, value)));
  bulkDialog.showModal();
}
function closeStatusModal() {
  bulkDialog.close();
}
async function submitStatusModal() {
  const ids = getSelectedIds();
  const action = bulkDialog.dataset.action;
  if (!bulkSelect.value) {
    bulkSelect.focus();
    return;
  }
  const button = bulkDialog.querySelector('.btn-primary');
  button.disabled = true;
  const field = action === 'voice' ? 'voice_part' : 'status';
  const d = await adminFetch('/admin/members/manage', {
    method: 'POST', body: JSON.stringify({ ids, action, [field]: bulkSelect.value })
  });
  button.disabled = false;
  closeStatusModal();
  if (d.success) { showToast(d.message); setTimeout(() => location.reload(), 550); }
  else showToast(d.message, 'error');
}
if (selectAll) window.addEventListener('pageshow', updateBar);
</script>
