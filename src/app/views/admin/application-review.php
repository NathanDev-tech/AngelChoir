<div class="page-header">
  <div class="page-header-left">
    <h1>Xem xét đơn gia nhập</h1>
    <p><?= htmlspecialchars($app['name']) ?> · Nộp ngày <?= date('d/m/Y · H:i', strtotime($app['created_at'])) ?></p>
  </div>
  <div class="page-header-actions"><a href="/admin/applications" class="btn btn-outline"><i data-lucide="arrow-left"></i> Quay lại</a></div>
</div>

<?php if (!empty($error)): ?><div class="alert alert-danger"><i data-lucide="alert-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if (!empty($saved)): ?><div class="alert alert-success"><i data-lucide="check-circle-2"></i> Đã lưu kết quả xem xét đơn.</div><?php endif; ?>

<?php
$badges = ['pending'=>'badge-yellow','approved'=>'badge-green','rejected'=>'badge-red','withdrawn'=>'badge-gray'];
$labels = ['pending'=>'Chờ duyệt','approved'=>'Đã duyệt','rejected'=>'Từ chối','withdrawn'=>'Đã rút'];
?>

<div class="admin-equal-grid">
  <!-- Thông tin đơn -->
  <div class="card">
    <div class="card-header"><div class="card-title"><div class="icon-wrap" style="background:var(--navy-50);color:var(--navy-800)"><i data-lucide="user"></i></div>Thông tin ứng viên</div></div>
    <div class="card-body">
      <table style="width:100%;font-size:.875rem;border-collapse:collapse">
        <tr><td style="color:var(--slate-500);padding:.5rem 0;width:110px;font-weight:600">Họ tên</td><td><strong><?= htmlspecialchars($app['name']) ?></strong></td></tr>
        <tr><td style="color:var(--slate-500);padding:.5rem 0;font-weight:600">Điện thoại</td><td class="tabular-nums"><?= htmlspecialchars($app['phone']) ?></td></tr>
        <tr><td style="color:var(--slate-500);padding:.5rem 0;font-weight:600">Ngày nộp</td><td><?= date('d/m/Y · H:i', strtotime($app['created_at'])) ?></td></tr>
        <tr><td style="color:var(--slate-500);padding:.5rem 0;font-weight:600">Trạng thái</td><td><span class="badge <?= $badges[$app['status']] ?? 'badge-gray' ?>"><?= $labels[$app['status']] ?? $app['status'] ?></span></td></tr>
      </table>
      <div class="divider"></div>
      <div style="font-weight:700;font-size:.8rem;color:var(--slate-600);text-transform:uppercase;letter-spacing:.05em;margin-bottom:.65rem">Nguyện vọng tham gia</div>
      <div style="font-size:.9rem;color:var(--slate-700);line-height:1.75;white-space:pre-wrap;background:var(--ivory-50);padding:1rem 1.15rem;border-radius:var(--radius);border:1px solid var(--ivory-200)"><?= htmlspecialchars($app['motivation']) ?></div>
    </div>
  </div>

  <!-- Form duyệt -->
  <div class="card">
    <div class="card-header"><div class="card-title"><div class="icon-wrap" style="background:var(--gold-50);color:var(--gold-700)"><i data-lucide="clipboard-check"></i></div>Phản hồi Ban Điều Hành</div></div>
    <div class="card-body">
      <form method="POST">
        <div class="form-group">
          <label class="form-label">Quyết định xét duyệt</label>
          <select class="form-control" name="status" <?= $app['status'] !== 'pending' ? 'disabled' : '' ?>>
            <option value="pending"  <?= $app['status'] === 'pending'  ? 'selected' : '' ?>>Chờ duyệt (chỉ lưu ghi chú)</option>
            <option value="approved" <?= $app['status'] === 'approved' ? 'selected' : '' ?>>Duyệt đơn gia nhập</option>
            <option value="rejected" <?= $app['status'] === 'rejected' ? 'selected' : '' ?>>Từ chối đơn</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Ghi chú phỏng vấn / phản hồi cho ứng viên</label>
          <textarea class="form-control" name="notes" style="min-height:150px" placeholder="Nhập lịch hẹn thử giọng, bè dự kiến hoặc lời nhắn gửi ứng viên…" <?= $app['status'] !== 'pending' ? 'readonly' : '' ?>><?= htmlspecialchars($app['interview_notes'] ?? '') ?></textarea>
        </div>
        <div style="display:flex;gap:.65rem;flex-wrap:wrap">
          <button type="submit" class="btn btn-primary" <?= $app['status'] !== 'pending' ? 'disabled' : '' ?>>
            <i data-lucide="save"></i> Lưu quyết định
          </button>
          <?php if ($app['status'] !== 'pending' && empty($app['archived_at'])): ?>
            <button type="submit" name="_archive" value="1" class="btn btn-outline" onclick="return confirm('Lưu trữ đơn này?')">
              <i data-lucide="archive"></i> Lưu trữ đơn
            </button>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>
