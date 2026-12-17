<?php
$today = new DateTimeImmutable('today', $monday->getTimezone());
$end = $monday->modify('+6 days');
$available = $monday > $auto_end ? $slots : [];
foreach ($events as $ev) {
    $date = (new DateTimeImmutable($ev['starts_at']))->setTimezone($monday->getTimezone());
    unset($available[$ev['kind'] . '-' . $date->format('Y-m-d')]);
}
?>
<div class="page-header">
  <div class="page-header-left">
    <h1>Lịch tuần</h1>
    <p>Lịch được tạo tự động đến hết <?= $auto_end->format('d/m/Y') ?> và bổ sung mỗi tuần.</p>
  </div>
  <a href="/admin/events/add" class="btn btn-outline"><i data-lucide="plus"></i> Thêm buổi</a>
</div>
<?php if (isset($week_result)): ?>
  <p class="alert alert-success" role="status"><?= $week_result ? "Đã thêm $week_result buổi." : 'Các buổi đã chọn đã có trên lịch hoặc đã bị hủy.' ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?><p class="alert alert-danger"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<section class="week-plan card" aria-label="Các buổi trong tuần">
  <div class="week-switch">
    <a href="?date=<?= $monday->modify('-7 days')->format('Y-m-d') ?>" class="btn btn-outline" aria-label="Tuần trước"><i data-lucide="chevron-left"></i></a>
    <strong><?= $monday->format('d/m') ?> – <?= $end->format('d/m/Y') ?></strong>
    <a href="?date=<?= $monday->modify('+7 days')->format('Y-m-d') ?>" class="btn btn-outline" aria-label="Tuần sau"><i data-lucide="chevron-right"></i></a>
  </div>
  <div class="week-options">
    <a class="btn btn-ghost" href="/admin/events/week">Tuần này</a>
    <a class="btn btn-ghost" href="/admin/events">Tất cả lịch <i data-lucide="arrow-right"></i></a>
  </div>
  <?php foreach ($events as $ev):
    $start = (new DateTimeImmutable($ev['starts_at']))->setTimezone($monday->getTimezone());
    $isMass = $ev['kind'] === 'liturgy';
    $isToday = $start->format('Y-m-d') === $today->format('Y-m-d');
    $url = '/admin/events/' . $ev['id'];
    $removed = !empty($ev['archived_at']);
  ?>
    <article class="week-row <?= $isToday ? 'is-today' : '' ?>">
      <span class="time-tile <?= $isMass ? '' : 'practice' ?>"><?= $start->format('H:i') ?></span>
      <div class="week-title">
        <small><?= $isToday ? 'Hôm nay' : WeeklySchedule::DAYS[$start->format('w')] ?> · <?= $start->format('d/m') ?> · <?= $isMass ? 'Phụng vụ' : 'Tập hát' ?><?= $removed ? ' · Đã xóa' : '' ?></small>
        <a href="<?= $url ?>"><?= htmlspecialchars($ev['title']) ?></a>
      </div>
      <div class="agenda-actions">
        <?php if ($removed): ?>
          <a class="btn btn-outline" href="<?= $url ?>">Xem chi tiết</a>
        <?php else: ?>
          <a class="btn btn-outline" href="<?= $url ?><?= $isMass ? '#songPlanCard' : '' ?>"><?= $isMass ? 'Nhập bài hát' : 'Chỉnh sửa' ?></a>
          <a class="btn btn-primary" href="/admin/attendance/<?= $ev['id'] ?>">Điểm danh</a>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
  <?php if (!$events && !$available): ?><p class="empty-state">Tuần này chưa có buổi nào.</p><?php endif; ?>
</section>

<?php if ($available): ?>
<form method="post" action="/admin/events/week?date=<?= $monday->format('Y-m-d') ?>" class="week-plan card advance-plan">
  <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['week_token']) ?>"/>
  <div class="week-options">
    <strong>Chuẩn bị trước lịch cho tuần xa hơn</strong>
    <label><input type="checkbox" id="allSlots"/> Chọn tất cả</label>
  </div>
  <?php foreach ($available as $key => $slot): $start = new DateTimeImmutable($slot['starts_at']); ?>
    <div class="week-row">
      <label>
        <input type="checkbox" name="slots[]" value="<?= $key ?>" checked/>
        <span class="time-tile <?= $slot['kind'] === 'liturgy' ? '' : 'practice' ?>"><?= $start->format('H:i') ?></span>
        <span><?= htmlspecialchars($slot['title']) ?><small><?= $start->format('d/m') ?></small></span>
      </label>
    </div>
  <?php endforeach; ?>
  <div class="week-options">
    <span id="slotCount" role="status"></span>
    <button class="btn btn-primary"><i data-lucide="calendar-plus"></i> Tạo trước</button>
  </div>
</form>
<script>
const weekForm = document.querySelector('.advance-plan');
const slots = [...weekForm.querySelectorAll('input[name="slots[]"]:enabled')];
const allSlots = document.getElementById('allSlots');
function refreshSlots() {
  const count = slots.filter(slot => slot.checked).length;
  allSlots.checked = count > 0 && count === slots.length;
  allSlots.indeterminate = count > 0 && count < slots.length;
  allSlots.disabled = !slots.length;
  weekForm.querySelector('button').disabled = count === 0;
  document.getElementById('slotCount').textContent = slots.length ? count + ' buổi đã chọn' : 'Không còn buổi cần đăng';
}
allSlots.addEventListener('change', () => slots.forEach(slot => slot.checked = allSlots.checked));
weekForm.addEventListener('change', refreshSlots);
window.addEventListener('pageshow', refreshSlots);
refreshSlots();
</script>
<?php endif; ?>
