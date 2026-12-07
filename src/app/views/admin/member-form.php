<?php $isEdit = !empty($member); ?>
<div class="page-header">
  <div class="page-header-left">
    <h1><?= $isEdit ? 'Chỉnh sửa ca viên' : 'Thêm ca viên mới' ?></h1>
    <p><?= $isEdit ? htmlspecialchars($member['name']) : 'Điền đầy đủ thông tin hồ sơ ca viên' ?></p>
  </div>
  <div class="page-header-actions">
    <a href="/admin/members" class="btn btn-outline"><i data-lucide="arrow-left"></i> Quay lại</a>
  </div>
</div>

<?php if (!empty($error)): ?><div class="alert alert-danger"><i data-lucide="alert-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if (!empty($saved)): ?><div class="alert alert-success"><i data-lucide="check-circle-2"></i> Đã lưu hồ sơ ca viên thành công.</div><?php endif; ?>
<?php if ($isEdit && !empty($member['archived_at'])): ?>
  <div class="alert alert-warning"><i data-lucide="archive"></i> Hồ sơ này đang nằm trong mục Đã xóa.</div>
<?php endif; ?>

<div class="admin-split-grid">
  <form method="POST">
    <div class="card">
      <div class="card-header">
        <div class="card-title"><div class="icon-wrap" style="background:var(--navy-50);color:var(--navy-800)"><i data-lucide="user"></i></div>Thông tin hồ sơ</div>
      </div>
      <div class="card-body">
        <div class="form-row">
          <div class="form-group"><label class="form-label">STT trong sổ</label><input class="form-control" type="number" name="roster_no" min="1" max="999999" value="<?= htmlspecialchars((string)($member['roster_no'] ?? '')) ?>"/></div>
          <div class="form-group"><label class="form-label">Tên Thánh</label><input class="form-control" name="saint_name" maxlength="100" value="<?= htmlspecialchars($member['saint_name'] ?? '') ?>" placeholder="Giuse, Maria…"/></div>
          <div class="form-group"><label class="form-label">Họ và tên <span class="required">*</span></label><input class="form-control" name="name" required maxlength="160" value="<?= htmlspecialchars($member['name'] ?? '') ?>" placeholder="Nguyễn Văn An"/></div>
          <div class="form-group"><label class="form-label">Ngày sinh / Năm sinh</label><input class="form-control" name="birth_date" placeholder="1995 hoặc 1995-08-15" value="<?= htmlspecialchars($member['birth_date'] ?? '') ?>"/></div>
          <div class="form-group"><label class="form-label">Số điện thoại</label><div class="input-group"><div class="input-icon"><i data-lucide="phone"></i></div><input class="form-control" type="tel" name="phone" value="<?= htmlspecialchars($member['phone'] ?? '') ?>" placeholder="0901 234 567"/></div></div>
          <div class="form-group"><label class="form-label">Lớp / Nhóm</label><input class="form-control" name="member_class" maxlength="60" value="<?= htmlspecialchars($member['member_class'] ?? '') ?>"/></div>
          <div class="form-group"><label class="form-label">Bổn phận</label><input class="form-control" name="duty" maxlength="100" value="<?= htmlspecialchars($member['duty'] ?? '') ?>" placeholder="Ca viên, Bè trưởng, Đệm đàn…"/></div>
          <div class="form-group"><label class="form-label">Bè hát</label>
            <select class="form-control" name="voice_part">
              <?php foreach (['Soprano','Alto','Tenor','Bass','Chưa xếp'] as $vp): ?>
                <option value="<?= $vp ?>" <?= ($member['voice_part'] ?? 'Chưa xếp') === $vp ? 'selected' : '' ?>><?= $vp ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group"><label class="form-label">Trạng thái</label>
            <select class="form-control" name="roster_status">
              <option value="">Chưa ghi</option>
              <?php foreach (['Hoạt động','Tạm nghỉ','Nghỉ hẳn'] as $rs): ?>
                <option value="<?= $rs ?>" <?= ($member['roster_status'] ?? '') === $rs ? 'selected' : '' ?>><?= $rs ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="divider"></div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Email liên hệ</label><div class="input-group"><div class="input-icon"><i data-lucide="mail"></i></div><input class="form-control" type="email" name="email" value="<?= htmlspecialchars($member['email'] ?? '') ?>"/></div></div>
          <div class="form-group"><label class="form-label">URL ảnh đại diện</label><input class="form-control" type="url" name="photo" maxlength="2048" value="<?= htmlspecialchars($member['photo'] ?? '') ?>" placeholder="https://…"/></div>
          <div class="form-group" style="grid-column:1/-1"><label class="form-label">Ghi chú</label><textarea class="form-control" name="notes" maxlength="5000"><?= htmlspecialchars($member['notes'] ?? '') ?></textarea></div>
        </div>

        <div style="display:flex;gap:.65rem;flex-wrap:wrap;margin-top:.5rem">
          <button type="submit" class="btn btn-primary" <?= $isEdit && !empty($member['archived_at']) ? 'disabled' : '' ?>>
            <i data-lucide="save"></i> <?= $isEdit ? 'Lưu thay đổi' : 'Thêm ca viên' ?>
          </button>
          <?php if ($isEdit && empty($member['archived_at'])): ?>
            <button type="submit" name="_delete" value="1" class="btn btn-danger" onclick="return confirm('Chuyển ca viên này vào mục Đã xóa?')">
              <i data-lucide="trash-2"></i> Xóa hồ sơ
            </button>
          <?php elseif ($isEdit && !empty($member['archived_at'])): ?>
            <button type="submit" name="_restore" value="1" class="btn btn-outline">
              <i data-lucide="rotate-ccw"></i> Khôi phục hồ sơ
            </button>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </form>

  <?php if ($isEdit): ?>
  <div style="display:flex;flex-direction:column;gap:1rem">
    <div class="card">
      <div class="card-header">
        <div class="card-title"><div class="icon-wrap" style="background:var(--navy-50);color:var(--navy-800)"><i data-lucide="link"></i></div>Liên kết tài khoản</div>
      </div>
      <div class="card-body">
        <p style="font-size:.82rem;color:var(--slate-500);margin-bottom:.9rem;line-height:1.55">
          Gắn UUID tài khoản thành viên để ca viên tự xem được lịch sử chuyên cần cá nhân trên cổng thông tin.
        </p>
        <div class="form-group" style="margin-bottom:.75rem">
          <input class="form-control" id="accountUuid" placeholder="UUID tài khoản (để trống để gỡ)"/>
        </div>
        <button type="button" class="btn btn-primary btn-sm w-full" onclick="linkAccount()"><i data-lucide="link"></i> Lưu liên kết</button>
        <div id="linkMsg" style="margin-top:.65rem;font-size:.8rem;font-weight:600"></div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <a href="/admin/attendance/stats" class="btn btn-outline btn-sm w-full"><i data-lucide="bar-chart-2"></i> Xem thống kê chuyên cần</a>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php if ($isEdit): ?>
<script>
fetch('/admin/members/<?= $member['id'] ?>/account-info')
  .then(r => r.json())
  .then(d => {
    if (d.success && d.data?.user_id) document.getElementById('accountUuid').value = d.data.user_id;
  }).catch(() => {});

async function linkAccount() {
  const uid = document.getElementById('accountUuid').value.trim() || null;
  const d = await adminFetch('/admin/members/<?= $member['id'] ?>/account', {
    method: 'POST',
    body: JSON.stringify({ user_id: uid })
  });
  const msg = document.getElementById('linkMsg');
  msg.textContent = d.message;
  msg.style.color = d.success ? '#16A34A' : '#DC2626';
  showToast(d.message, d.success ? 'success' : 'error');
}
</script>
<?php endif; ?>
