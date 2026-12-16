<?php
$isEdit = !empty($event);
if (!$isEdit) {
    $event = ['kind' => ($_GET['kind'] ?? '') === 'liturgy' ? 'liturgy' : 'rehearsal'];
}
if (!empty($error)) {
    $fields = ["kind","title","starts_at","location","notes","entrance","psalm","alleluia","offertory","communion","recessional"];
    $event = array_replace($event ?? [], array_intersect_key($_POST, array_flip($fields)));
}
?>
<div class="page-header">
  <div class="page-header-left">
    <h1><?= $isEdit ? 'Chỉnh sửa lịch' : 'Thêm lịch mới' ?></h1>
    <p><?= $isEdit ? htmlspecialchars($event['title']) : 'Tạo lịch tập hát hoặc lịch phụng vụ mới' ?></p>
  </div>
  <div class="page-header-actions">
    <a href="/admin/events" class="btn btn-outline"><i data-lucide="arrow-left"></i> Quay lại</a>
    <?php if ($isEdit && empty($event['archived_at'])): ?>
      <a href="/admin/attendance/<?= $event['id'] ?>" class="btn btn-primary"><i data-lucide="check-circle-2"></i> Điểm danh buổi này</a>
    <?php endif; ?>
  </div>
</div>

<?php if (!empty($error)): ?><div class="alert alert-danger"><i data-lucide="alert-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if (empty($error) && !empty($saved)): ?><div class="alert alert-success"><i data-lucide="check-circle-2"></i> Đã lưu thông tin lịch thành công.</div><?php endif; ?>
<?php if ($isEdit && !empty($event['archived_at'])): ?><div class="alert alert-warning"><i data-lucide="archive"></i> Lịch này đang ở trong mục Đã xóa.</div><?php endif; ?>

<form method="POST" class="record-form">
<div class="admin-split-grid">
  <div style="display:flex;flex-direction:column;gap:1.25rem">

    <div class="card">
      <div class="card-header"><div class="card-title"><div class="icon-wrap" style="background:var(--navy-50);color:var(--navy-800)"><i data-lucide="calendar-days"></i></div>Thông tin chung</div></div>
      <div class="card-body">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="kindSelect">Loại lịch <span class="required">*</span></label>
            <select class="form-control" name="kind" id="kindSelect" required>
              <option value="rehearsal" <?= ($event['kind'] ?? '') === 'rehearsal' ? 'selected' : '' ?>>Tập hát</option>
              <option value="liturgy"   <?= ($event['kind'] ?? '') === 'liturgy'   ? 'selected' : '' ?>>Phụng vụ</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="title">Tiêu đề <span class="required">*</span></label>
            <input class="form-control" name="title" id="title" required maxlength="160" value="<?= htmlspecialchars($event['title'] ?? '') ?>" placeholder="Thánh lễ chiều…"/>
          </div>
          <div class="form-group">
            <label class="form-label" for="starts_at">Thời gian bắt đầu (giờ Việt Nam) <span class="required">*</span></label>
            <input class="form-control" type="datetime-local" name="starts_at" id="starts_at" required value="<?= htmlspecialchars(!empty($error) ? $event['starts_at'] : ($isEdit ? (new DateTimeImmutable($event['starts_at']))->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'))->format('Y-m-d\TH:i') : '')) ?>"/>
          </div>
          <div class="form-group">
            <label class="form-label" for="location">Địa điểm</label>
            <div class="input-group"><div class="input-icon"><i data-lucide="map-pin"></i></div>
            <input class="form-control" name="location" id="location" maxlength="500" value="<?= htmlspecialchars($event['location'] ?? '') ?>" placeholder="Nhà thờ Bắc Hòa"/></div>
          </div>
          <div class="form-group" style="grid-column:1/-1;margin-bottom:0">
            <label class="form-label" for="notes">Ghi chú</label>
            <textarea class="form-control" name="notes" id="notes" maxlength="10000" placeholder="Dặn dò trang phục, tập sớm 15 phút…"><?= htmlspecialchars($event['notes'] ?? '') ?></textarea>
          </div>
        </div>
      </div>
    </div>

    <div class="card" id="songPlanCard" style="display:<?= ($event['kind'] ?? 'rehearsal') === 'liturgy' ? 'block' : 'none' ?>">
      <div class="card-header"><div class="card-title"><div class="icon-wrap" style="background:var(--gold-50);color:var(--gold-700)"><i data-lucide="list-music"></i></div>Phiếu bài hát phụng vụ <span class="badge badge-gold" id="planCount"></span></div></div>
      <div class="card-body">
        <div class="form-row">
          <?php foreach ([['entrance','Nhập Lễ'],['psalm','Đáp Ca'],['alleluia','Tung Hô Tin Mừng'],['offertory','Dâng Lễ'],['communion','Hiệp Lễ'],['recessional','Kết Lễ']] as [$k, $lbl]): ?>
            <div class="form-group"><label class="form-label" for="<?= $k ?>"><?= $lbl ?></label><input class="form-control" name="<?= $k ?>" id="<?= $k ?>" maxlength="500" value="<?= htmlspecialchars($event[$k] ?? '') ?>" placeholder="Tên bài hát…"/></div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  </div>

  <!-- Sidebar Actions -->
  <div class="card">
    <div class="card-header"><div class="card-title"><div class="icon-wrap" style="background:var(--ivory-100);color:var(--slate-700)"><i data-lucide="settings-2"></i></div>Lưu &amp; Tùy chọn</div></div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:.75rem">
      <button type="submit" class="btn btn-primary w-full"><i data-lucide="save"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Tạo lịch mới' ?></button>
      <?php if ($isEdit && empty($event['archived_at'])): ?>
        <button type="submit" name="_delete" value="1" class="btn btn-danger w-full" onclick="return confirm('Xóa lịch này?')"><i data-lucide="trash-2"></i> Xóa lịch</button>
      <?php elseif ($isEdit && !empty($event['archived_at'])): ?>
        <button type="submit" name="_restore" value="1" class="btn btn-outline w-full"><i data-lucide="rotate-ccw"></i> Khôi phục lịch</button>
      <?php endif; ?>
      <a href="/admin/events" class="btn btn-ghost w-full"><i data-lucide="x"></i> Hủy</a>
    </div>
  </div>
</div>
</form>

<script>
document.getElementById('kindSelect')?.addEventListener('change', e => {
  document.getElementById('songPlanCard').style.display = e.target.value === 'liturgy' ? 'block' : 'none';
});
function updateSongCount() {
  const fields = document.querySelectorAll('#songPlanCard input');
  document.getElementById('planCount').textContent = [...fields].filter(field => field.value.trim()).length + '/6';
}
document.getElementById('songPlanCard').addEventListener('input', updateSongCount);
updateSongCount();
</script>
