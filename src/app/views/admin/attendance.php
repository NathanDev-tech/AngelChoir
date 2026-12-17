<div class="page-header">
  <div class="page-header-left">
    <h1>Điểm danh</h1>
    <p><strong><a href="/admin/events/<?= $event['id'] ?>"><?= htmlspecialchars($event['title']) ?></a></strong> · <?= $event['kind'] === 'liturgy' ? 'Phụng vụ' : 'Tập hát' ?> · <?= (new DateTimeImmutable($event['starts_at']))->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'))->format('H:i · d/m/Y') ?></p>
  </div>
  <a href="/admin/events/<?= $event['id'] ?>" class="btn btn-outline"><i data-lucide="calendar-days"></i> Chi tiết buổi</a>
</div>
<div class="rollcall" data-event="<?= $event['id'] ?>" data-version="<?= (int)$version ?>">
  <div class="att-counts" role="group" aria-label="Lọc theo trạng thái">
    <?php foreach (['unset'=>'Chưa điểm danh','present'=>'Có mặt','excused'=>'Vắng có phép','absent'=>'Vắng không phép'] as $key=>$label): ?>
      <button type="button" data-filter="<?= $key ?>" aria-pressed="false">
        <strong>0</strong><?= $label ?>
      </button>
    <?php endforeach; ?>
  </div>
  <div class="tools-panel">
    <div class="tool-row">
      <input type="search" class="form-control member-search" id="searchMember" aria-label="Tìm ca viên" placeholder="Tìm ca viên…"/>
      <select class="form-control" id="filterPart" aria-label="Bè hát">
        <option value="">Tất cả bè</option>
        <?php foreach (['Soprano','Alto','Tenor','Bass','Chưa xếp'] as $vp): ?>
          <option><?= $vp ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="tool-row">
      <label><input type="checkbox" id="selectAll"/> <span id="selectedCount"></span></label>
      <button type="button" class="btn btn-ghost" id="resetFilters">Đặt lại</button>
      <select class="form-control" id="bulkStatus" aria-label="Trạng thái hàng loạt">
        <option value="present">Có mặt</option>
        <option value="excused">Vắng có phép</option>
        <option value="absent">Vắng không phép</option>
      </select>
      <button type="button" class="btn btn-outline" id="applyBulk">Áp dụng</button>
    </div>
  </div>
  <p id="noMatches" class="empty-state" hidden>Không có ca viên phù hợp.</p>
  <div class="roll-list">
    <table class="data-table" id="attTable">
      <thead>
        <tr><th aria-label="Chọn"></th><th>Ca viên</th><th>Bè hát</th><th>Trạng thái</th><th>Ghi chú</th></tr>
      </thead>
      <tbody>
      <?php
      $vpB = ['Soprano'=>'badge-soprano','Alto'=>'badge-alto','Tenor'=>'badge-tenor','Bass'=>'badge-bass','Chưa xếp'=>'badge-gray'];
      $vpAv = ['Soprano'=>'vp-soprano','Alto'=>'vp-alto','Tenor'=>'vp-tenor','Bass'=>'vp-bass'];
      foreach ($members as $m):
        $row = $rows_map[$m['id']] ?? ['status'=>'','note'=>''];
        $st  = $row['status'] ?? '';
      ?>
        <tr data-id="<?= $m['id'] ?>" data-part="<?= htmlspecialchars($m['voice_part'] ?? '') ?>" data-name="<?= htmlspecialchars($m['name']) ?>" data-status="<?= htmlspecialchars($st) ?>">
          <td><label><input type="checkbox" class="row-cb" aria-label="Chọn <?= htmlspecialchars($m['name']) ?>"/></label></td>
          <td>
            <div style="display:flex;align-items:center;gap:.7rem">
              <div class="member-avatar <?= $vpAv[$m['voice_part']] ?? '' ?>"><?= mb_strtoupper(mb_substr($m['name'], 0, 1)) ?></div>
              <span style="font-weight:600;color:var(--slate-900)"><?= htmlspecialchars($m['name']) ?></span>
            </div>
          </td>
          <td><span class="badge <?= $vpB[$m['voice_part']] ?? 'badge-gray' ?>"><?= htmlspecialchars($m['voice_part'] ?? '—') ?></span></td>
          <td>
            <div class="seg-group" role="group" aria-label="Trạng thái <?= htmlspecialchars($m['name']) ?>">
              <button type="button" class="seg-btn" data-val="present">
                <i data-lucide="check"></i> Có mặt
              </button>
              <button type="button" class="seg-btn" data-val="excused">
                <i data-lucide="clock"></i> Có phép
              </button>
              <button type="button" class="seg-btn" data-val="absent">
                <i data-lucide="x"></i> Không phép
              </button>
            </div>
          </td>
          <td>
            <input type="text" class="form-control note-inp" style="padding:.42rem .75rem;min-width:170px"
                   data-id="<?= $m['id'] ?>" maxlength="1000"
                   aria-label="Ghi chú cho <?= htmlspecialchars($m['name']) ?>" value="<?= htmlspecialchars($row['note'] ?? '') ?>" placeholder="Ghi chú…"/>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="save-strip">
    <div>
      <strong id="progressText" role="status"></strong>
      <progress id="progress" max="<?= max(1,count($members)) ?>" value="0" aria-label="Tiến độ điểm danh"></progress>
    </div>
    <button class="btn btn-outline" id="undoAttendance" aria-label="Hoàn tác lần cuối" title="Hoàn tác lần cuối" disabled><i data-lucide="undo-2"></i></button>
    <button class="btn btn-primary" id="saveBtn" disabled>Lưu</button>
  </div>
</div>
<script defer src="/assets/attendance.js?v=20261216b"></script>
