<?php
$isEdit = !empty($item);
$newUuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
    mt_rand(0,0xffff), mt_rand(0,0xffff), mt_rand(0,0xffff),
    mt_rand(0,0x0fff)|0x4000, mt_rand(0,0x3fff)|0x8000,
    mt_rand(0,0xffff), mt_rand(0,0xffff), mt_rand(0,0xffff));
?>
<div class="page-header">
  <div class="page-header-left">
    <h1><?= $isEdit ? 'Chỉnh sửa thông báo' : 'Soạn thông báo mới' ?></h1>
    <p><?= $isEdit ? htmlspecialchars($item['title']) : 'Gửi tin tức, nhắc lịch đến toàn thể ca đoàn' ?></p>
  </div>
  <div class="page-header-actions"><a href="/admin/announcements" class="btn btn-outline"><i data-lucide="arrow-left"></i> Quay lại</a></div>
</div>

<?php if (!empty($error)): ?><div class="alert alert-danger"><i data-lucide="alert-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if (!empty($saved)): ?><div class="alert alert-success"><i data-lucide="check-circle-2"></i> Đã lưu thay đổi thông báo.</div><?php endif; ?>

<div class="admin-split-grid">
  <form method="POST">
    <?php if (!$isEdit): ?><input type="hidden" name="id" value="<?= $newUuid ?>"/><?php endif; ?>
    <div class="card">
      <div class="card-header"><div class="card-title"><div class="icon-wrap" style="background:var(--gold-50);color:var(--gold-700)"><i data-lucide="bell"></i></div>Nội dung thông báo</div></div>
      <div class="card-body">
        <div class="form-group">
          <label class="form-label">Tiêu đề <span class="required">*</span></label>
          <input class="form-control" name="title" required maxlength="160" value="<?= htmlspecialchars($item['title'] ?? '') ?>" placeholder="Thông báo tập hát chuẩn bị Lễ Trọng…"/>
        </div>
        <div class="form-group">
          <label class="form-label">Nội dung chi tiết <span class="required">*</span></label>
          <textarea class="form-control" name="body" required maxlength="10000" style="min-height:220px" placeholder="Nhập nội dung thông báo gửi đến ca viên…"><?= htmlspecialchars($item['body'] ?? '') ?></textarea>
        </div>
        <label style="display:inline-flex;align-items:center;gap:.6rem;cursor:pointer;font-size:.875rem;font-weight:600;color:var(--slate-700);padding:.45rem .85rem;background:var(--gold-50);border:1px solid var(--gold-200);border-radius:var(--radius)">
          <input type="checkbox" name="pinned" value="1" <?= !empty($item['pinned']) ? 'checked' : '' ?> style="accent-color:var(--gold-600);width:16px;height:16px">
          <i data-lucide="pin" style="width:15px;height:15px;color:var(--gold-700)"></i> Ghim thông báo lên đầu
        </label>
        <div style="display:flex;gap:.65rem;margin-top:1.35rem;flex-wrap:wrap">
          <button type="submit" class="btn btn-gold"><i data-lucide="send"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Đăng thông báo' ?></button>
          <?php if ($isEdit && empty($item['archived_at'])): ?>
            <button type="submit" name="_delete" value="1" class="btn btn-danger" onclick="return confirm('Xóa thông báo này?')"><i data-lucide="trash-2"></i> Xóa</button>
          <?php elseif ($isEdit && !empty($item['archived_at'])): ?>
            <button type="submit" name="_restore" value="1" class="btn btn-outline"><i data-lucide="rotate-ccw"></i> Khôi phục</button>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </form>

  <div class="card">
    <div class="card-header"><div class="card-title"><div class="icon-wrap" style="background:var(--ivory-100);color:var(--navy-900)"><i data-lucide="info"></i></div>Hướng dẫn</div></div>
    <div class="card-body">
      <p style="font-size:.84rem;color:var(--slate-600);line-height:1.65">
        Thông báo sau khi đăng sẽ hiển thị ngay tại <strong>Trang chủ</strong> và mục <strong>Hộp thư thông báo</strong> của tất cả thành viên.
      </p>
      <div class="divider"></div>
      <p style="font-size:.82rem;color:var(--slate-500);line-height:1.6">
        <strong style="color:var(--slate-800)">Ghim lên đầu:</strong> Các thông báo quan trọng được ghim sẽ luôn xuất hiện ở vị trí đầu tiên.
      </p>
    </div>
  </div>
</div>
