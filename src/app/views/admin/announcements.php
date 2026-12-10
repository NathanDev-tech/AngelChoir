<div class="page-header">
  <div class="page-header-left">
    <h1>Thông báo ca đoàn</h1>
    <p>Tổng <?= (int)$paging['total'] ?> thông báo · <?= $archived ? 'Đã xóa' : 'Đang hiển thị' ?></p>
  </div>
  <div class="page-header-actions">
    <a href="/admin/announcements/add" class="btn btn-gold"><i data-lucide="bell-plus"></i> Soạn thông báo</a>
  </div>
</div>

<?php if (!empty($_GET['sent'])): ?>
  <div class="alert alert-success"><i data-lucide="check-circle-2"></i> Đã gửi thông báo đến các thành viên ca đoàn.</div>
<?php endif; ?>

<div class="card" style="margin-bottom:1.25rem">
  <div class="card-body" style="padding:.875rem 1.25rem">
    <div style="display:flex;gap:.75rem;align-items:center;flex-wrap:wrap;justify-content:space-between">
      <div class="pill-tabs">
        <a href="/admin/announcements" class="pill-tab <?= !$archived ? 'active' : '' ?>">Đang hiển thị</a>
        <a href="/admin/announcements?archived=1" class="pill-tab <?= $archived ? 'active' : '' ?>"><i data-lucide="archive"></i> Đã xóa</a>
      </div>
    </div>
  </div>
</div>

<?php if (empty($items)): ?>
  <div class="empty-state">
    <div class="empty-icon"><i data-lucide="bell-off"></i></div>
    <h4>Chưa có thông báo nào</h4>
    <p><?= $archived ? 'Chưa có thông báo nào bị xóa.' : 'Hãy soạn thông báo đầu tiên cho ca đoàn.' ?></p>
    <?php if (!$archived): ?>
      <a href="/admin/announcements/add" class="btn btn-gold btn-sm" style="margin-top:1rem"><i data-lucide="plus"></i> Soạn thông báo</a>
    <?php endif; ?>
  </div>
<?php else: ?>
  <div style="display:flex;flex-direction:column;gap:.9rem">
  <?php foreach ($items as $item): ?>
    <div class="card card-hover" style="<?= !empty($item['pinned']) ? 'border-color:var(--gold-200)' : '' ?>">
      <div class="card-body" style="padding:1.35rem 1.5rem">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:.65rem;flex-wrap:wrap">
          <div style="display:flex;align-items:center;gap:.45rem;flex-wrap:wrap">
            <?php if ($item['pinned']): ?><span class="badge badge-gold"><i data-lucide="pin"></i> Ghim</span><?php endif; ?>
            <?php if ($item['archived_at']): ?><span class="badge badge-gray">Đã xóa</span><?php endif; ?>
            <?php if ($item['edited_at']): ?><span class="badge badge-blue">Đã chỉnh sửa</span><?php endif; ?>
          </div>
          <span style="font-size:.75rem;color:var(--slate-400);flex-shrink:0"><?= date('d/m/Y · H:i', strtotime($item['published_at'])) ?></span>
        </div>

        <h3 style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.1rem;font-weight:700;color:var(--slate-900);margin-bottom:.45rem">
          <?= htmlspecialchars($item['title']) ?>
        </h3>
        <div style="font-size:.875rem;color:var(--slate-600);line-height:1.65;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">
          <?= htmlspecialchars($item['body']) ?>
        </div>

        <div style="display:flex;gap:.5rem;margin-top:1.1rem;flex-wrap:wrap">
          <a href="/admin/announcements/<?= $item['id'] ?>" class="btn btn-outline btn-xs"><i data-lucide="pencil"></i> Chỉnh sửa</a>
          <?php if (!$item['archived_at']): ?>
            <button type="button" class="btn btn-ghost btn-xs" onclick="togglePin('<?= $item['id'] ?>', <?= $item['pinned'] ? 'false' : 'true' ?>)">
              <i data-lucide="pin"></i> <?= $item['pinned'] ? 'Bỏ ghim' : 'Ghim lên đầu' ?>
            </button>
            <button type="button" class="btn btn-danger btn-xs" onclick="archiveAnn('<?= $item['id'] ?>', true)">
              <i data-lucide="trash-2"></i> Xóa
            </button>
          <?php else: ?>
            <button type="button" class="btn btn-outline btn-xs" onclick="archiveAnn('<?= $item['id'] ?>', false)">
              <i data-lucide="rotate-ccw"></i> Khôi phục
            </button>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  </div>

  <?php if ($paging['pages'] > 1): ?>
    <div class="pagination" style="margin-top:1.5rem;justify-content:center">
      <?php for ($p = 1; $p <= $paging['pages']; $p++): ?>
        <a href="?page=<?= $p ?>&archived=<?= !empty($archived) ? 1 : 0 ?>" class="page-btn <?= $p === $paging['page'] ? 'active' : '' ?>"><?= $p ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
<?php endif; ?>

<script>
async function togglePin(id, pinned) {
  const d = await adminFetch('/admin/announcements/' + id + '/pin', {
    method: 'POST',
    body: JSON.stringify({ pinned })
  });
  if (d.success) { showToast(d.message, 'success'); setTimeout(() => location.reload(), 550); }
  else showToast(d.message, 'error');
}

async function archiveAnn(id, archive) {
  if (!confirm(archive ? 'Chuyển thông báo này vào mục Đã xóa?' : 'Khôi phục thông báo này?')) return;
  const endpoint = '/admin/announcements/' + id + (archive ? '/archive' : '/restore');
  const d = await adminFetch(endpoint, { method: 'POST' });
  if (d.success) { showToast(d.message, 'success'); setTimeout(() => location.reload(), 550); }
  else showToast(d.message, 'error');
}
</script>
