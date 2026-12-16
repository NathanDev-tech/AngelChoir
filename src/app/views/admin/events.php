<?php
$vnDays = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
?>
<div class="page-header">
  <div class="page-header-left">
    <h1><?= htmlspecialchars($page_title) ?></h1>
    <p>Tổng <?= (int)$paging['total'] ?> lịch · <?= $archived ? 'Đã xóa' : 'Hiện đang sử dụng' ?></p>
  </div>
  <div class="page-header-actions">
    <?php if (!$archived): ?>
      <a href="/admin/events/add" class="btn btn-primary"><i data-lucide="calendar-plus"></i> Thêm lịch mới</a>
    <?php else: ?>
      <a href="/admin/events" class="btn btn-outline"><i data-lucide="arrow-left"></i> Lịch đang dùng</a>
    <?php endif; ?>
  </div>
</div>

<?php if (!empty($_GET['deleted'])): ?>
  <div class="alert alert-success"><i data-lucide="check-circle-2"></i> Đã chuyển lịch vào mục Đã xóa.</div>
<?php endif; ?>

<div class="card" style="margin-bottom:1.25rem">
  <div class="card-body" style="padding:.9rem 1.25rem">
    <form method="GET" style="display:flex;flex-wrap:wrap;gap:.75rem;align-items:center">
      <div class="pill-tabs">
        <a href="?kind=&period=<?= urlencode($period) ?>&month=<?= urlencode($_GET['month'] ?? '') ?>&archived=<?= $archived ? 1 : 0 ?>" class="pill-tab <?= $kind === '' ? 'active' : '' ?>">Tất cả</a>
        <a href="?kind=rehearsal&period=<?= urlencode($period) ?>&month=<?= urlencode($_GET['month'] ?? '') ?>&archived=<?= $archived ? 1 : 0 ?>" class="pill-tab <?= $kind === 'rehearsal' ? 'active' : '' ?>"><i data-lucide="music"></i> Tập hát</a>
        <a href="?kind=liturgy&period=<?= urlencode($period) ?>&month=<?= urlencode($_GET['month'] ?? '') ?>&archived=<?= $archived ? 1 : 0 ?>" class="pill-tab <?= $kind === 'liturgy' ? 'active' : '' ?>"><i data-lucide="church"></i> Phụng vụ</a>
      </div>
      <input type="hidden" name="kind" value="<?= htmlspecialchars($kind) ?>"/>
      <select class="form-control" name="period" style="width:auto" onchange="this.form.submit()">
        <option value="upcoming" <?= $period === 'upcoming' ? 'selected' : '' ?>>Sắp tới</option>
        <option value="all"      <?= $period === 'all'      ? 'selected' : '' ?>>Tất cả thời gian</option>
        <option value="past"     <?= $period === 'past'     ? 'selected' : '' ?>>Đã qua</option>
      </select>
      <input class="form-control" type="month" name="month" value="<?= htmlspecialchars($_GET['month'] ?? '') ?>" style="width:auto"/>
      <label style="display:flex;align-items:center;gap:.45rem;font-size:.82rem;color:var(--slate-600);cursor:pointer">
        <input type="checkbox" name="archived" value="1" <?= !empty($archived) ? 'checked' : '' ?> style="accent-color:var(--navy-800);width:15px;height:15px"> Đã xóa
      </label>
      <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="filter"></i> Lọc</button>
      <?php if ($kind || $period !== 'upcoming' || !empty($_GET['month']) || $archived): ?>
        <a href="/admin/events" class="btn btn-outline btn-sm"><i data-lucide="rotate-ccw"></i></a>
      <?php endif; ?>
    </form>
  </div>
</div>

<?php if (empty($events)): ?>
  <div class="empty-state">
    <div class="empty-icon"><i data-lucide="calendar-x"></i></div>
    <h4>Không có lịch nào phù hợp</h4>
    <p>Thử đổi bộ lọc hoặc tạo buổi tập hát / phụng vụ mới.</p>
    <a href="/admin/events/add" class="btn btn-primary btn-sm" style="margin-top:1rem"><i data-lucide="plus"></i> Thêm lịch</a>
  </div>
<?php else: ?>
<div class="card">
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Buổi sinh hoạt</th>
          <th>Loại</th>
          <th>Thời gian</th>
          <th>Địa điểm</th>
          <th>Phiếu bài hát</th>
          <th class="col-actions">Thao tác</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($events as $ev):
        $dt = (new DateTimeImmutable($ev['starts_at']))->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'));
        $vnDay = $vnDays[(int)$dt->format('w')];
        $songs = ['entrance','psalm','alleluia','offertory','communion','recessional'];
        $filled = count(array_filter($songs, fn($s) => !empty($ev[$s])));
      ?>
        <tr>
          <td>
            <div class="col-name">
              <a href="/admin/events/<?= $ev['id'] ?>" style="color:var(--navy-900)"><?= htmlspecialchars($ev['title']) ?></a>
            </div>
            <?php if ($ev['archived_at']): ?><span class="badge badge-gray" style="margin-top:.25rem">Đã xóa</span><?php endif; ?>
          </td>
          <td>
            <span class="badge <?= $ev['kind'] === 'liturgy' ? 'badge-navy' : 'badge-green' ?>">
              <?= $ev['kind'] === 'liturgy' ? 'Phụng vụ' : 'Tập hát' ?>
            </span>
          </td>
          <td style="font-size:.825rem;color:var(--slate-700);white-space:nowrap" class="tabular-nums">
            <strong><?= $dt->format('H:i') ?></strong> · <?= $vnDay ?>, <?= $dt->format('d/m/Y') ?>
          </td>
          <td style="font-size:.825rem;color:var(--slate-600);max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
            <?= htmlspecialchars($ev['location'] ?: '—') ?>
          </td>
          <td>
            <?php if ($ev['kind'] === 'liturgy'): ?>
              <span class="badge <?= $filled === 6 ? 'badge-green' : ($filled > 0 ? 'badge-yellow' : 'badge-gray') ?>"><?= $filled ?>/6 bài</span>
            <?php else: ?>
              <span style="color:var(--slate-300)">—</span>
            <?php endif; ?>
          </td>
          <td class="col-actions">
            <div style="display:flex;gap:.375rem;justify-content:flex-end">
              <a href="/admin/events/<?= $ev['id'] ?>" class="btn btn-outline btn-xs" data-tip="Chỉnh sửa"><i data-lucide="pencil"></i></a>
              <?php if (!$ev['archived_at']): ?>
                <a href="/admin/attendance/<?= $ev['id'] ?>" class="btn btn-primary btn-xs"><i data-lucide="check-circle-2"></i> Điểm danh</a>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if ($paging['pages'] > 1): ?>
    <div class="card-footer" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem">
      <span style="font-size:.8rem;color:var(--slate-500)">Hiển thị <?= count($events) ?> / <?= $paging['total'] ?> lịch</span>
      <div class="pagination">
        <?php for ($p = 1; $p <= $paging['pages']; $p++): ?>
          <a href="?page=<?= $p ?>&kind=<?= urlencode($kind) ?>&period=<?= urlencode($period) ?>&month=<?= urlencode($_GET['month'] ?? '') ?>&archived=<?= $archived ? 1 : 0 ?>" class="page-btn <?= $p === $paging['page'] ? 'active' : '' ?>"><?= $p ?></a>
        <?php endfor; ?>
      </div>
    </div>
  <?php endif; ?>
</div>
<?php endif; ?>
