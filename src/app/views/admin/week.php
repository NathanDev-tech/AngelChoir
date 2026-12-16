<?php
$today = new DateTimeImmutable('today', $monday->getTimezone());
$end = $monday->modify('+6 days');
?>
<div class="page-header">
  <div class="page-header-left">
    <h1>Lập lịch tuần</h1>
    <p>Đăng các buổi định kỳ để nhập bài hát và điểm danh. Buổi đã đổi giờ hoặc đã xóa sẽ được bỏ qua.</p>
  </div>
  <a href="/admin/events" class="btn btn-outline"><i data-lucide="calendar-days"></i> Xem lịch</a>
</div>
<?php if (isset($week_result)): ?>
  <p class="alert alert-success" role="status"><?= $week_result ? "Đã đăng $week_result buổi." : 'Các buổi đã chọn đã có trên lịch.' ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?><p class="alert alert-danger"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post" action="/admin/events/week?date=<?= $monday->format('Y-m-d') ?>" class="week-plan card">
  <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['week_token']) ?>"/>
  <div class="week-switch">
    <a href="?date=<?= $monday->modify('-7 days')->format('Y-m-d') ?>" class="btn btn-outline" aria-label="Tuần trước"><i data-lucide="chevron-left"></i></a>
    <strong><?= $monday->format('d/m') ?> – <?= $end->format('d/m/Y') ?></strong>
    <a href="?date=<?= $monday->modify('+7 days')->format('Y-m-d') ?>" class="btn btn-outline" aria-label="Tuần sau"><i data-lucide="chevron-right"></i></a>
  </div>
  <div class="week-options">
    <label><input type="checkbox" id="allSlots"/> Chọn tất cả</label>
    <a class="btn btn-ghost" href="/admin/events/week">Tuần này</a>
  </div>
  <?php foreach ($slots as $key => $slot):
    $start = new DateTimeImmutable($slot['starts_at']);
    $record = $existing[$slot['kind'] . $start->format('Y-m-d')] ?? null;
    $removed = !empty($record['archived_at']);
    if ($record) $start = (new DateTimeImmutable($record['starts_at']))->setTimezone($monday->getTimezone());
    $isMass = $slot['kind'] === 'liturgy';
  ?>
    <div class="week-row">
      <label>
        <input type="checkbox" name="slots[]" value="<?= $key ?>" <?= $record ? 'disabled' : ($start >= $today ? 'checked' : '') ?>/>
        <span class="time-tile <?= $isMass ? '' : 'practice' ?>"><?= $start->format('H:i') ?></span>
        <span>
          <strong><?= htmlspecialchars($record['title'] ?? $slot['title']) ?></strong>
          <small><?= $start->format('d/m') ?> · <?= $removed ? 'Đã xóa' : ($record ? 'Đã đăng' : htmlspecialchars($slot['location'])) ?></small>
        </span>
      </label>
      <?php if ($removed): ?>
        <a class="btn btn-outline btn-sm" href="/admin/events/<?= $record['id'] ?>">Xem</a>
      <?php elseif ($record): ?>
        <a class="btn btn-outline btn-sm" href="/admin/attendance/<?= $record['id'] ?>">Điểm danh</a>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  <div class="week-options">
    <span id="slotCount" role="status"></span>
    <button class="btn btn-primary"><i data-lucide="calendar-plus"></i> Đăng lịch</button>
  </div>
</form>
<script>
const weekForm = document.querySelector('.week-plan');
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
