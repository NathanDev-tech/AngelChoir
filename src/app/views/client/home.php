<?php
$vnDays = WeeklySchedule::DAYS;
?>
<section class="welcome" aria-labelledby="choir-title">
  <div>
    <h1 id="choir-title">Ca Đoàn Thiên Thần</h1>
    <p>Ca đoàn phục vụ các Thánh lễ chiều tại nhà thờ Bắc Hòa, Giáo phận Xuân Lộc.</p>
    <dl class="practice-times">
      <?php foreach (WeeklySchedule::TIMES as $kind => $rule): ?>
        <div>
          <dt><a href="/lich?kind=<?= $kind ?>"><?= $kind === 'liturgy' ? 'Hát lễ' : 'Tập hát' ?></a></dt>
          <dd><strong><?= $rule['time'] ?></strong> <?= WeeklySchedule::label($kind) ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
    <div class="welcome-links">
      <a href="/lich" class="btn btn-primary">Xem lịch sinh hoạt</a>
      <button type="button" class="listen" data-voice="all" aria-pressed="false">
        <span class="listen-icon"><i data-lucide="play"></i></span>
        <span class="listen-label">Nghe hòa âm</span>
      </button>
    </div>
    <p role="status" class="audio-message"></p>
  </div>
  <img src="/assets/images/angel-choir.webp" alt="Ba thiên thần cùng hát bên cuốn thánh ca"
       width="1983" height="793" fetchpriority="high"/>
</section>

<section class="home-section">
  <?php if (empty($db_connected)): ?>
    <p class="alert alert-warning" role="status">Chưa tải được đầy đủ lịch và thông báo. <a href="/">Thử lại</a></p>
  <?php endif; ?>
  <div class="feed-grid">
    <!-- Lịch sắp tới -->
    <div class="board">
      <div class="board-header">
        <h2 class="board-title">Lịch sắp tới</h2>
        <a href="/lich" class="btn btn-ghost btn-xs">Xem tất cả <i data-lucide="arrow-right"></i></a>
      </div>
      <div>
        <?php if (empty($upcoming_events)): ?>
          <div class="empty-state" style="margin:.85rem 0;padding:2.25rem 1rem">
            <div class="empty-icon"><i data-lucide="calendar"></i></div>
            <h4><?= empty($db_connected) ? 'Lịch định kỳ' : 'Chưa có lịch mới' ?></h4>
            <p>Hát lễ từ <?= WeeklySchedule::summary('liturgy') ?>. Tập hát vào <?= WeeklySchedule::summary('rehearsal') ?>.</p>
          </div>
        <?php else: ?>
          <?php foreach ($upcoming_events as $ev):
            $dt = (new DateTimeImmutable($ev['starts_at']))->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'));
            $vnDay = $vnDays[(int)$dt->format('w')];
            $isLiturgy = $ev['kind'] === 'liturgy';
            $evPayload = htmlspecialchars(json_encode([
              'title'      => $ev['title'],
              'kind'       => ($isLiturgy ? 'Phụng vụ' : 'Tập hát') . (!empty($ev['recurring']) ? ' · Định kỳ' : ''),
              'time'       => $vnDay . ', ' . $dt->format('d/m/Y · H:i'),
              'location'   => $ev['location'] ?? '',
              'notes'      => $ev['notes'] ?? '',
              'is_liturgy' => $isLiturgy,
              'songs'      => [
                'Nhập Lễ' => $ev['entrance'] ?? '', 'Đáp Ca' => $ev['psalm'] ?? '',
                'Tung Hô Tin Mừng' => $ev['alleluia'] ?? '', 'Dâng Lễ' => $ev['offertory'] ?? '',
                'Hiệp Lễ' => $ev['communion'] ?? '', 'Kết Lễ' => $ev['recessional'] ?? '',
              ],
            ], JSON_UNESCAPED_UNICODE), ENT_QUOTES);
          ?>
            <button type="button" class="ev-row" onclick='openEventModal(<?= $evPayload ?>)'>
              <div class="ev-date-box">
                <strong><?= $dt->format('d') ?></strong>
                <span>tháng <?= $dt->format('n') ?></span>
              </div>
              <div class="ev-info">
                <?php if (!empty($ev['recurring'])): ?><span class="badge badge-gold">Định kỳ</span><?php endif; ?>
                <h4><?= htmlspecialchars($ev['title']) ?></h4>
                <p><?= $dt->format('H:i') ?> · <?= $isLiturgy ? 'Phụng vụ' : 'Tập hát' ?><?= $ev['location'] ? ' · ' . htmlspecialchars($ev['location']) : '' ?></p>
              </div>
              <i data-lucide="chevron-right" style="width:16px;height:16px;color:var(--text-soft)"></i>
            </button>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Thông báo -->
    <div class="board">
      <div class="board-header">
        <h2 class="board-title">
          Thông báo
          <?php if (($unread_count ?? 0) > 0): ?>
            <span class="badge badge-red"><?= $unread_count ?> mới</span>
          <?php endif; ?>
        </h2>
        <a href="/hop-thu" class="btn btn-ghost btn-xs">Hộp thư <i data-lucide="arrow-right"></i></a>
      </div>
      <div>
        <?php if (empty($announcements)): ?>
          <div class="empty-state" style="margin:.85rem 0;padding:2.25rem 1rem">
            <div class="empty-icon"><i data-lucide="bell-off"></i></div>
            <h4><?= empty($db_connected) ? 'Chưa tải được thông báo' : 'Chưa có thông báo mới' ?></h4>
            <p>Các thông báo chính thức từ Ban Điều Hành sẽ được cập nhật tại đây.</p>
          </div>
        <?php else: ?>
          <?php foreach ($announcements as $ann):
            $annPayload = htmlspecialchars(json_encode([
              'title' => $ann['title'],
              'date'  => date('d/m/Y · H:i', strtotime($ann['published_at'])),
              'body'  => $ann['body'],
              'pinned'=> !empty($ann['pinned']),
            ], JSON_UNESCAPED_UNICODE), ENT_QUOTES);
          ?>
            <button type="button" class="ann-row" onclick='openAnnModal(<?= $annPayload ?>)'>
              <div style="display:flex;align-items:center;gap:.45rem;flex-wrap:wrap">
                <?php if ($ann['pinned']): ?><span class="badge badge-gold"><i data-lucide="pin"></i> Ghim</span><?php endif; ?>
                <?php if (!empty($session_user['user_id']) && empty($ann['is_read'])): ?><span class="badge badge-blue">Mới</span><?php endif; ?>
                <span class="text-xs text-muted" style="margin-left:auto"><?= date('d/m/Y', strtotime($ann['published_at'])) ?></span>
              </div>
              <h4><?= htmlspecialchars($ann['title']) ?></h4>
              <p><?= htmlspecialchars(mb_substr($ann['body'], 0, 140)) ?><?= mb_strlen($ann['body']) > 140 ? '…' : '' ?></p>
            </button>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="home-section" id="gioi-thieu">
  <div class="about-grid">
    <figure class="about-art">
      <img src="/assets/images/singing-angels.jpg" width="795" height="1300"
           loading="lazy" alt="Các thiên thần mặc áo lễ cùng cất tiếng hát bên sách nhạc"/>
      <figcaption>
        <a href="https://commons.wikimedia.org/wiki/File:Jan_van_Eyck_-_The_Ghent_Altarpiece_-_Singing_Angels_(detail)_-_WGA07641.jpg">Singing Angels</a> (trích đoạn) · Jan van Eyck
      </figcaption>
    </figure>
    <div>
      <h2 class="sec-title">Về ca đoàn</h2>
      <p>Ca Đoàn Thiên Thần thuộc Giáo xứ Bắc Hòa, Giáo hạt Phú Thịnh, Giáo phận Xuân Lộc.</p>
      <?php if ($member_count > 0): ?>
        <p>Hiện có <?= (int)$member_count ?> ca viên đang sinh hoạt trong <a href="#bon-be">bốn bè hát</a>.</p>
      <?php endif; ?>
      <p>Các ca viên gặp nhau vào tối <?= WeeklySchedule::label('rehearsal') ?> để tập từng bè, ghép giọng và chuẩn bị các bài hát theo mùa phụng vụ.</p>
      <blockquote>“Hát hay là cầu nguyện hai lần.”</blockquote>
    </div>
  </div>
</section>

<section class="home-section" id="bon-mang">
  <div class="sec-head">
    <img class="patron-emblem" src="/assets/emblem.webp" width="80" height="80"
         loading="lazy" alt="Huy hiệu Ca Đoàn Thiên Thần"/>
    <h2 class="sec-title">Ba Tổng Lãnh Thiên Thần</h2>
    <p class="sec-desc">Ca đoàn nhận Ba Tổng Lãnh Thiên Thần làm bổn mạng, noi gương tinh thần sứ giả, trung tín và đồng hành.</p>
  </div>

  <div class="arch-grid">
    <article class="arch-card">
      <span class="arch-role">Sứ giả Tin Mừng</span>
      <h3>Thánh Gabriel</h3>
      <p>Biểu tượng cho lời ca loan báo Tin Mừng cứu độ, nhắc nhở mỗi ca viên cất tiếng hát với tâm hồn thanh sạch và lòng hân hoan.</p>
      <div class="arch-latin">Fortitudo Dei — Sức mạnh của Thiên Chúa</div>
    </article>

    <article class="arch-card">
      <span class="arch-role">Đấng Bảo Trợ Kiên Trung</span>
      <h3>Thánh Michael</h3>
      <p>Gương mẫu lòng trung tín và sự vững vàng trong đức tin, gìn giữ ca đoàn luôn hiệp nhất và bền bỉ trong sứ vụ phụng vụ.</p>
      <div class="arch-latin">Quis ut Deus — Ai bằng Thiên Chúa</div>
    </article>

    <article class="arch-card">
      <span class="arch-role">Thiên Thần Đồng Hành</span>
      <h3>Thánh Raphael</h3>
      <p>Đồng hành và nâng đỡ cộng đoàn trên hành trình đức tin, đem lại sự bình an và chữa lành tâm hồn qua từng cung bậc thánh ca.</p>
      <div class="arch-latin">Medicina Dei — Phương dược của Thiên Chúa</div>
    </article>
  </div>
</section>

<section class="home-section" id="bon-be">
  <div class="voice-intro">
    <div>
      <h2 class="sec-title">Nghe từng bè hát</h2>
      <p class="sec-desc">Chọn một bè để nghe riêng, hoặc nghe cả bốn bè cùng lúc.</p>
    </div>
    <button type="button" class="btn btn-outline btn-sm" data-voice="all" aria-pressed="false">
      <i data-lucide="play"></i> <span class="listen-label">Nghe cả bốn bè</span>
    </button>
  </div>

  <p class="audio-message" role="status"></p>
  <div class="voices-wrap">
    <div class="voice-card" id="vc-soprano">
      <div class="voice-head">

        <button type="button" class="voice-play-btn" data-voice="soprano" aria-pressed="false" aria-label="Nghe bè Soprano"><i data-lucide="play"></i></button>
      </div>
      <h3>Soprano</h3>
      <span class="voice-sub">Nữ cao · Âm vực C4 – A5</span>
      <p>Đảm nhận giai điệu chính, mang lại sự trong sáng và bay bổng cho tác phẩm hợp xướng.</p>
    </div>

    <div class="voice-card" id="vc-alto">
      <div class="voice-head">

        <button type="button" class="voice-play-btn" data-voice="alto" aria-pressed="false" aria-label="Nghe bè Alto"><i data-lucide="play"></i></button>
      </div>
      <h3>Alto</h3>
      <span class="voice-sub">Nữ trầm · Âm vực F3 – D5</span>
      <p>Chất giọng ấm áp, dày dặn, tạo nền hòa âm mượt mà kết nối giữa bè cao và bè trầm.</p>
    </div>

    <div class="voice-card" id="vc-tenor">
      <div class="voice-head">

        <button type="button" class="voice-play-btn" data-voice="tenor" aria-pressed="false" aria-label="Nghe bè Tenor"><i data-lucide="play"></i></button>
      </div>
      <h3>Tenor</h3>
      <span class="voice-sub">Nam cao · Âm vực C3 – G4</span>
      <p>Giọng nam vang sáng, uyển chuyển, đem lại điểm nhấn trang trọng cho các câu xướng đáp.</p>
    </div>

    <div class="voice-card" id="vc-bass">
      <div class="voice-head">

        <button type="button" class="voice-play-btn" data-voice="bass" aria-pressed="false" aria-label="Nghe bè Bass"><i data-lucide="play"></i></button>
      </div>
      <h3>Bass</h3>
      <span class="voice-sub">Nam trầm · Âm vực E2 – E4</span>
      <p>Trụ cột vững chãi của toàn ca đoàn, giữ nhịp điệu và chiều sâu trầm hùng cho bản thánh ca.</p>
    </div>
  </div>
</section>

<section class="home-section">
  <div class="join-banner">
    <div>
      <h2>Bạn muốn hát cùng ca đoàn?</h2>
      <p>
        Gửi đơn đăng ký hoặc đến gặp ca đoàn trong buổi tập vào <?= WeeklySchedule::summary('rehearsal') ?> tại Nhà thờ Bắc Hòa.
      </p>
    </div>
    <div style="display:flex;gap:.75rem;flex-wrap:wrap">
      <a href="/gia-nhap" class="btn btn-primary"><i data-lucide="file-text"></i> Đăng ký gia nhập</a>
      <?php if (empty($session_user['user_id'])): ?>
        <a href="/login" class="btn btn-outline">Đăng nhập</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Preview Modal -->
<dialog id="homeModal" class="modal-overlay" aria-labelledby="hmTitle" onclick="if(event.target===this)closeHomeModal()">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title" id="hmTitle">Chi tiết</div>
      <button type="button" class="modal-close" onclick="closeHomeModal()" aria-label="Đóng"><i data-lucide="x" style="width:16px;height:16px"></i></button>
    </div>
    <div class="modal-body" id="hmBody"></div>
    <div class="modal-footer" id="hmFooter">
      <button type="button" class="btn btn-outline btn-sm" onclick="closeHomeModal()">Đóng</button>
    </div>
  </div>
</dialog>

<script defer src="/assets/harmony.js?v=20261216"></script>
<script>
function esc(s) {
  return String(s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
}
function openEventModal(ev) {
  document.getElementById('hmTitle').textContent = ev.title;
  let html = `<div style="display:flex;gap:.5rem;margin-bottom:.9rem;flex-wrap:wrap">
    <span class="badge ${ev.is_liturgy ? 'badge-navy' : 'badge-green'}">${esc(ev.kind)}</span>
    <span class="badge badge-gray">${esc(ev.time)}</span>
  </div>`;
  if (ev.location) html += `<p class="text-sm text-muted mb-3"><strong style="color:var(--navy-900)">Địa điểm:</strong> ${esc(ev.location)}</p>`;
  if (ev.notes) html += `<div style="padding:.85rem 1rem;background:var(--ivory-50);border:1px solid var(--ivory-200);border-radius:10px;font-size:.875rem;margin-bottom:1rem;white-space:pre-wrap">${esc(ev.notes)}</div>`;
  if (ev.is_liturgy) {
    html += `<div style="font-size: .8125rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--gold-700);margin-bottom:.6rem">Phiếu bài hát phụng vụ</div><div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem">`;
    for (const [k, v] of Object.entries(ev.songs)) {
      html += `<div style="padding:.55rem .75rem;background:var(--ivory-50);border:1px solid var(--ivory-200);border-radius:8px">
        <div style="font-size: .75rem;font-weight:700;color:var(--text-soft);text-transform:uppercase">${esc(k)}</div>
        <div style="font-size: .875rem;font-weight:600;color:${v ? 'var(--navy-900)' : 'var(--text-soft)'}">${esc(v || 'Chưa cập nhật')}</div>
      </div>`;
    }
    html += `</div>`;
  }
  document.getElementById('hmBody').innerHTML = html;
  document.getElementById('hmFooter').innerHTML = `<button type="button" class="btn btn-outline btn-sm" onclick="closeHomeModal()">Đóng</button><a href="/lich" class="btn btn-primary btn-sm">Xem lịch ca đoàn</a>`;
  document.getElementById('homeModal').showModal();
}
function openAnnModal(ann) {
  document.getElementById('hmTitle').textContent = ann.title;
  document.getElementById('hmBody').innerHTML = `
    <div style="display:flex;gap:.5rem;align-items:center;margin-bottom:1rem">
      ${ann.pinned ? '<span class="badge badge-gold">Ghim</span>' : ''}
      <span class="text-xs text-muted">${esc(ann.date)}</span>
    </div>
    <div style="font-size:.925rem;color:var(--text-dark);line-height:1.75;white-space:pre-wrap">${esc(ann.body)}</div>`;
  document.getElementById('hmFooter').innerHTML = `<button type="button" class="btn btn-outline btn-sm" onclick="closeHomeModal()">Đóng</button><a href="/hop-thu" class="btn btn-primary btn-sm">Mở hộp thư</a>`;
  document.getElementById('homeModal').showModal();
}
function closeHomeModal() { document.getElementById('homeModal').close(); }
</script>
