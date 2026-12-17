<?php
$zone = new DateTimeZone('Asia/Ho_Chi_Minh');
$today = new DateTimeImmutable('today', $zone);
$songs = ['entrance'=>'Nhập lễ','psalm'=>'Đáp ca','alleluia'=>'Tung hô Tin Mừng','offertory'=>'Dâng lễ','communion'=>'Hiệp lễ','recessional'=>'Kết lễ'];
$listUrl = static function (array $changes) use ($kind, $period, $month, $archived, $rollcall): string {
    $query = array_replace([
        'kind' => $kind, 'period' => $period, 'month' => $month, 'archived' => $archived,
        'mode' => $rollcall ? 'attendance' : '',
    ], $changes);
    return '/admin/events?' . htmlspecialchars(http_build_query(array_filter($query)));
};
?>
<div class="page-header">
  <div class="page-header-left">
    <h1><?= htmlspecialchars($page_title) ?></h1>
    <p>Tổng <?= (int)$paging['total'] ?> lịch · <?= $archived ? 'Đã xóa' : 'Hiện đang sử dụng' ?></p>
  </div>
  <div class="page-header-actions">
    <?php if (!$archived): ?>
      <a href="/admin/events/week" class="btn btn-primary"><i data-lucide="calendar-days"></i> Lịch tuần</a>
      <a href="/admin/events/add?kind=<?= urlencode($kind) ?>" class="btn btn-outline"><i data-lucide="plus"></i> Thêm buổi</a>
    <?php else: ?>
      <a href="/admin/events" class="btn btn-outline"><i data-lucide="arrow-left"></i> Lịch đang dùng</a>
    <?php endif; ?>
  </div>
</div>

<?php if (!empty($_GET['deleted'])): ?>
  <div class="alert alert-success"><i data-lucide="check-circle-2"></i> Đã chuyển lịch vào mục Đã xóa.</div>
<?php endif; ?>

<form class="tools-panel" method="get">
  <nav class="event-tabs" aria-label="Loại lịch">
    <?php foreach ([''=>'Tất cả','liturgy'=>'Phụng vụ','rehearsal'=>'Tập hát'] as $value=>$label): ?>
      <a href="<?= $listUrl(['kind'=>$value]) ?>" <?= $kind === $value ? 'aria-current="page"' : '' ?>><?= $label ?></a>
    <?php endforeach; ?>
  </nav>
  <input type="hidden" name="kind" value="<?= htmlspecialchars($kind) ?>"/>
  <?php if ($rollcall): ?><input type="hidden" name="mode" value="attendance"/><?php endif; ?>
  <div class="tool-row">
    <select class="form-control" name="period" aria-label="Khoảng thời gian" onchange="this.form.elements.month.value=''; this.form.submit()">
      <?php if ($month): ?><option selected disabled>Theo tháng</option><?php endif; ?>
      <?php foreach (['today'=>'Hôm nay','upcoming'=>'Sắp tới','past'=>'Đã qua','all'=>'Tất cả thời gian'] as $key=>$label): ?>
        <option value="<?= $key ?>" <?= !$month && $period === $key ? 'selected' : '' ?>><?= $label ?></option>
      <?php endforeach; ?>
    </select>
    <input class="form-control" type="month" aria-label="Tháng" name="month" value="<?= htmlspecialchars($month) ?>"/>
    <?php if (!$rollcall): ?>
      <label><input type="checkbox" name="archived" value="1" <?= $archived ? 'checked' : '' ?>/> Đã xóa</label>
    <?php endif; ?>
    <button class="btn btn-primary"><i data-lucide="filter"></i> Lọc</button>
    <?php if ($month || $kind || $archived || $period !== 'upcoming'): ?>
      <a class="btn btn-ghost" href="<?= $rollcall ? '/admin/events?mode=attendance&period=today' : '/admin/events' ?>">Đặt lại</a>
    <?php endif; ?>
  </div>
</form>
<?php if (!$events): ?>
  <div class="empty-state">
    <div class="empty-icon"><i data-lucide="calendar-x"></i></div>
    <h4>Chưa có buổi nào phù hợp</h4>
    <p>Hát lễ từ <?= WeeklySchedule::summary('liturgy') ?>. Tập hát vào <?= WeeklySchedule::summary('rehearsal') ?>.</p>
    <a href="<?= $listUrl(['month'=>'', 'period'=>'all', 'archived'=>false]) ?>" class="btn btn-outline mt-3">Xem tất cả thời gian</a>
  </div>
<?php else: ?>
<div class="event-agenda">
  <?php foreach ($events as $ev):
    $dt = (new DateTimeImmutable($ev['starts_at']))->setTimezone($zone);
    $isToday = $dt->format('Y-m-d') === $today->format('Y-m-d');
    $isMass = $ev['kind'] === 'liturgy';
    $filled = count(array_filter(array_keys($songs), fn($key) => trim($ev[$key] ?? '') !== ''));
  ?>
    <article class="agenda-item <?= $isToday ? 'is-today' : '' ?>">
      <time datetime="<?= $dt->format('c') ?>"><b><?= $dt->format('d') ?></b>Th <?= $dt->format('m') ?></time>
      <div class="agenda-info">
        <span class="badge <?= $isMass ? 'badge-navy' : 'badge-green' ?>"><?= $isMass ? 'Phụng vụ' : 'Tập hát' ?></span>
        <?php if ($isToday): ?><span class="badge badge-gold">Hôm nay</span><?php endif; ?>
        <h2><a href="/admin/events/<?= $ev['id'] ?>"><?= htmlspecialchars($ev['title']) ?></a></h2>
        <p><strong><?= $dt->format('H:i') ?></strong> · <?= WeeklySchedule::DAYS[$dt->format('w')] ?>, <?= $dt->format('d/m/Y') ?></p>
        <?php if ($ev['location']): ?><p><?= htmlspecialchars($ev['location']) ?></p><?php endif; ?>
      </div>
      <div class="agenda-actions">
        <a class="btn btn-outline" href="/admin/events/<?= $ev['id'] ?>"><i data-lucide="pencil"></i> <?= $archived ? 'Chi tiết' : 'Chỉnh sửa' ?></a>
        <?php if (!$archived): ?>
          <a class="btn btn-primary" href="/admin/attendance/<?= $ev['id'] ?>"><i data-lucide="list-checks"></i> Điểm danh</a>
        <?php endif; ?>
      </div>
      <?php if ($isMass): ?>
        <details class="song-plan">
          <summary>Phiếu bài hát <span class="badge <?= $filled === 6 ? 'badge-green' : 'badge-gold' ?>"><?= $filled ?>/6</span></summary>
          <dl>
            <?php foreach ($songs as $key=>$label): ?>
              <dt><?= $label ?></dt><dd><?= htmlspecialchars($ev[$key] ?: 'Chưa chọn') ?></dd>
            <?php endforeach; ?>
          </dl>
          <?php if (!$archived): ?>
            <a href="/admin/events/<?= $ev['id'] ?>#songPlanCard" class="btn btn-outline"><i data-lucide="music"></i> Nhập bài hát</a>
          <?php endif; ?>
          <button class="btn btn-outline" type="button" onclick="copyPlan(this)"><i data-lucide="copy"></i> Sao chép phiếu</button>
        </details>
      <?php endif; ?>
    </article>
  <?php endforeach; ?>
  <?php if ($paging['pages'] > 1): ?>
    <div class="card-footer" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem">
      <span style="font-size: .875rem;color:var(--slate-500)">Hiển thị <?= count($events) ?> / <?= $paging['total'] ?> lịch</span>
      <div class="pagination">
        <?php for ($p = 1; $p <= $paging['pages']; $p++): ?>
          <a href="<?= $listUrl(['page'=>$p]) ?>" class="page-btn <?= $p === $paging['page'] ? 'active' : '' ?>"><?= $p ?></a>
        <?php endfor; ?>
      </div>
    </div>
  <?php endif; ?>
</div>
<?php endif; ?>
<script>
async function copyPlan(button) {
  const item = button.closest('article');
  const lines = [...item.querySelectorAll('dt')].map(label => label.textContent + ' — ' + label.nextElementSibling.textContent);
  const text = [item.querySelector('h2').textContent, ...[...item.querySelectorAll('p')].map(p => p.textContent), ...lines].join('\n');
  try {
    await navigator.clipboard.writeText(text);
    showToast('Đã sao chép phiếu bài hát.');
  } catch {
    window.prompt('Sao chép nội dung phiếu bài hát', text);
  }
}
</script>
