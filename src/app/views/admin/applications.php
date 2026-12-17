<div class="page-header">
  <div class="page-header-left">
    <h1>Duyệt đơn gia nhập</h1>
    <p>Tổng <?= (int)$paging['total'] ?> đơn · <?= $archived ? 'Đã lưu trữ' : 'Đang xử lý' ?></p>
  </div>
</div>

<div class="card" style="margin-bottom:1.25rem">
  <div class="card-body" style="padding:.9rem 1.25rem">
    <form method="GET" style="display:flex;gap:.75rem;align-items:center;flex-wrap:wrap">
      <div class="pill-tabs">
        <a href="?status=&archived=<?= $archived ? 1 : 0 ?>" class="pill-tab <?= $status === '' ? 'active' : '' ?>">Tất cả</a>
        <a href="?status=pending&archived=<?= $archived ? 1 : 0 ?>" class="pill-tab <?= $status === 'pending' ? 'active' : '' ?>">Chờ duyệt</a>
        <a href="?status=approved&archived=<?= $archived ? 1 : 0 ?>" class="pill-tab <?= $status === 'approved' ? 'active' : '' ?>">Đã duyệt</a>
        <a href="?status=rejected&archived=<?= $archived ? 1 : 0 ?>" class="pill-tab <?= $status === 'rejected' ? 'active' : '' ?>">Từ chối</a>
        <a href="?status=withdrawn&archived=<?= $archived ? 1 : 0 ?>" class="pill-tab <?= $status === 'withdrawn' ? 'active' : '' ?>">Đã rút</a>
      </div>
      <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>"/>
      <label style="display:flex;align-items:center;gap:.45rem;font-size: .875rem;color:var(--slate-600);cursor:pointer;margin-left:auto">
        <input type="checkbox" name="archived" value="1" <?= !empty($archived) ? 'checked' : '' ?> onchange="this.form.submit()" style="accent-color:var(--navy-800);width:15px;height:15px"> Đã lưu trữ
      </label>
    </form>
  </div>
</div>

<?php if (empty($items)): ?>
  <div class="empty-state">
    <div class="empty-icon"><i data-lucide="inbox"></i></div>
    <h4>Không có đơn gia nhập nào</h4>
    <p>Thử đổi bộ lọc trạng thái để xem các đơn khác.</p>
  </div>
<?php else: ?>
<div class="card">
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Người nộp đơn</th>
          <th>SĐT</th>
          <th>Ngày nộp</th>
          <th>Trạng thái</th>
          <th>Ghi chú phỏng vấn</th>
          <th class="col-actions">Thao tác</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $badges = ['pending'=>'badge-yellow','approved'=>'badge-green','rejected'=>'badge-red','withdrawn'=>'badge-gray'];
      $labels = ['pending'=>'Chờ duyệt','approved'=>'Đã duyệt','rejected'=>'Từ chối','withdrawn'=>'Đã rút'];
      foreach ($items as $app):
      ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:.7rem">
              <div class="member-avatar"><?= mb_strtoupper(mb_substr($app['name'], 0, 1)) ?></div>
              <div class="col-name"><?= htmlspecialchars($app['name']) ?></div>
            </div>
          </td>
          <td style="font-size: .875rem;color:var(--slate-600)" class="tabular-nums"><?= htmlspecialchars($app['phone']) ?></td>
          <td style="font-size: .875rem;color:var(--slate-600);white-space:nowrap"><?= date('d/m/Y', strtotime($app['created_at'])) ?></td>
          <td><span class="badge <?= $badges[$app['status']] ?? 'badge-gray' ?>"><?= $labels[$app['status']] ?? $app['status'] ?></span></td>
          <td style="font-size: .875rem;color:var(--slate-500);max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
            <?= htmlspecialchars($app['interview_notes'] ?: '—') ?>
          </td>
          <td class="col-actions">
            <a href="/admin/applications/<?= $app['id'] ?>" class="btn <?= $app['status']==='pending'?'btn-gold':'btn-outline' ?> btn-xs">
              <i data-lucide="eye"></i> Xem xét
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if ($paging['pages'] > 1): ?>
    <div class="card-footer" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.75rem">
      <span style="font-size: .875rem;color:var(--slate-500)">Hiển thị <?= count($items) ?> / <?= $paging['total'] ?> đơn</span>
      <div class="pagination">
        <?php for ($p = 1; $p <= $paging['pages']; $p++): ?>
          <a href="?page=<?= $p ?>&status=<?= urlencode($status) ?>&archived=<?= !empty($archived) ? 1 : 0 ?>" class="page-btn <?= $p === $paging['page'] ? 'active' : '' ?>"><?= $p ?></a>
        <?php endfor; ?>
      </div>
    </div>
  <?php endif; ?>
</div>
<?php endif; ?>
