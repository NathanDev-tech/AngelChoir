<?php
$vnDays = WeeklySchedule::DAYS;
?>
<style>
.hero {
  position: relative;
  isolation: isolate;
  background: #fbefda;
}
.hero-art, .hero::before {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: 60% 28%;
  z-index: -2;
}
.hero::before {
  content: "";
  z-index: -1;
  background: linear-gradient(90deg, #fcf3e3f5, #fcf3e3df 27%, #fcf3e38c 40%, transparent 56%);
}
.hero-inner {
  max-width: 1260px;
  padding: clamp(4rem, 6vw, 7rem) 1.5rem;
  margin: auto;
}
.hero-eyebrow {
  display: flex;
  align-items: center;
  gap: .85rem;
  color: var(--gold-700);
  font-size: .76rem;
  font-weight: 600;
  letter-spacing: .17em;
  text-transform: uppercase;
}
.hero-eyebrow::before { content: ""; width: 2.6rem; height: 1px; background: var(--gold-600); }
.hero-title {
  font: 600 clamp(4.6rem, 7.25vw, 7.3rem)/.97 'Cormorant Garamond', Georgia, serif;
  letter-spacing: -.035em;
  margin: 1.55rem 0 1.4rem;
  color: #391d1d;
}
.hero-title span { display: block; font-style: italic; color: var(--navy-800); }
.hero-subtitle { text-wrap: balance; color: #594135; max-width: min(39vw, 27rem); line-height: 1.8; }
.hero-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 1.5rem; margin-top: 2rem; }
.hero-actions .btn { min-height: 50px; border-radius: 99px; }
.listen { display: inline-flex; align-items: center; gap: .65rem; font-weight: 600; font-size: .9rem; color: var(--navy-900); }
.listen-icon {
  display: grid; place-items: center; width: 42px; height: 42px;
  border: 1px solid #98644b; border-radius: 50%; background: #fff9;
}
.listen:hover .listen-icon, .listen[aria-pressed="true"] .listen-icon { background: var(--navy-900); color: white; }
.listen-icon svg, .voice-play-btn svg { width: 15px; height: 15px; fill: currentColor; }
.stats-wrap { background: linear-gradient(110deg, #471522, #752539 55%, #501728); color: white; }
.stats-grid {
  display: grid; grid-template-columns: repeat(4, auto); max-width: 1260px;
  margin: auto; padding: 2rem 1.5rem;
}
.stat-cell { display: flex; align-items: center; gap: 1rem; justify-content: center; }
.stat-cell + .stat-cell { border-left: 1px solid #ffe2ab42; }
.stat-cell svg { width: 29px; height: 29px; color: var(--gold-400); stroke-width: 1.45; }
.stat-cell strong { display: block; font-size: 1rem; font-weight: 500; }
.stat-cell span { display: block; color: #f2dcd5; font-size: .78rem; }
.stat-cell:hover strong { text-decoration: underline; text-underline-offset: 4px; }
@media (max-width: 1024px) {
  .hero-art { object-position: 73% center; }
  .hero::before { background: linear-gradient(90deg, #fcf3e3fa, #fcf3e3d9 32%, transparent 55%); }
  .hero-actions { gap: 1rem; }
  .hero-actions .btn { padding: .8rem 1rem; }
  .hero-inner { padding-block: 3rem; }
  .hero-title { font-size: 7.8vw; }
  .hero-subtitle { font-size: .91rem; }
  .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 1.4rem; }
  .stat-cell { justify-content: start; }
  .stat-cell + .stat-cell { border: 0; }
}
@media (max-width: 800px) {
  .hero { padding-top: min(62vw, 355px); text-align: center; }
  .hero-art, .hero::before { height: min(76vw, 445px); object-position: 92% 25%; }
  .hero::before { background: linear-gradient(transparent 60%, #fbefda 99%); }
  .hero-inner { padding: 1.4rem 1rem 2.4rem; }
  .hero-eyebrow, .hero-actions { justify-content: center; }
  .hero-eyebrow { font-size: .7rem; }
  .hero-eyebrow::after { content: ""; width: 2.6rem; height: 1px; background: var(--gold-600); }
  .hero-title { font-size: clamp(3.65rem, 14vw, 5rem); margin: 1.2rem auto; }
  .hero-subtitle { max-width: 26rem; margin: auto; }
  .hero-actions { margin-top: 1.4rem; }
  .hero-actions .btn, .listen { font-size: .82rem; }
  .stats-grid { gap: 1.5rem .5rem; padding: 1.6rem .75rem; }
  .stat-cell { flex-direction: column; gap: .5rem; text-align: center; }
  .stat-cell strong { font-size: .84rem; }
  .stat-cell span { font-size: .7rem; }
  .stat-cell svg { width: 24px; height: 24px; }
}

/* ── SHARED SECTION WRAP ───────────────────────────────────────── */
.home-section { max-width: 1180px; margin: 0 auto; padding: 4.25rem 1.5rem 0; }
.sec-head { margin-bottom: 2rem; }
.sec-head.center { text-align: center; max-width: 640px; margin-left: auto; margin-right: auto; }
.sec-kicker {
  display: inline-block;
  font-size: .72rem; font-weight: 700; color: var(--gold-700);
  text-transform: uppercase; letter-spacing: .12em; margin-bottom: .5rem;
}
.sec-title {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: clamp(1.85rem, 3.2vw, 2.5rem);
  font-weight: 700; color: var(--navy-900); line-height: 1.15; margin-bottom: .6rem;
}
.sec-desc { font-size: .95rem; color: var(--text-muted); line-height: 1.7; }

/* ── INTRO / ABOUT ─────────────────────────────────────────────── */
.about-grid { display: grid; grid-template-columns: 1fr 1.15fr; gap: 4rem; align-items: center; }
.about-art { max-width: 480px; margin: auto; text-align: center; }
.about-art img {
  width: 100%; height: auto; aspect-ratio: 1.08; object-fit: cover; object-position: top;
  border-radius: 40% 40% 8px 8px; padding: 6px; border: 1px solid var(--gold-500);
}
.about-art figcaption { margin-top: .65rem; font-size: .78rem; color: var(--text-muted); }
.about-art a { text-decoration: underline; text-underline-offset: 3px; }
.about-pillars { display: grid; grid-template-columns: 1fr; gap: .9rem; margin-top: 1.5rem; }
.pillar-item {
  display: flex; align-items: flex-start; gap: .85rem;
  padding: .9rem 1rem; background: var(--ivory-50);
  border: 1px solid var(--ivory-200); border-radius: var(--radius);
}
.pillar-ic {
  width: 34px; height: 34px; border-radius: 8px;
  background: var(--navy-900); color: var(--gold-400);
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.pillar-ic svg { width: 16px; height: 16px; }
.pillar-item strong { display: block; font-size: .9rem; color: var(--navy-900); margin-bottom: .15rem; }
.pillar-item p { font-size: .83rem; color: var(--text-muted); line-height: 1.55; }

/* ── THREE ARCHANGELS ──────────────────────────────────────────── */
.patron-emblem {
  width: 80px; height: 80px; margin: 0 auto .85rem;
  border-radius: 50%; border: 1px solid var(--gold-500);
  background: #fff; object-fit: cover;
}
.arch-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
.arch-card {
  background: #fff; border: 1px solid var(--ivory-200); border-radius: var(--radius-xl);
  padding: 1.75rem 1.5rem; display: flex; flex-direction: column;
  border-top: 3px solid var(--gold-500);
  box-shadow: var(--shadow-xs);
}
.arch-seal {
  width: 48px; height: 48px; border-radius: 50%;
  background: var(--ivory-100); border: 1px solid var(--gold-200);
  display: flex; align-items: center; justify-content: center;
  color: var(--navy-900); margin-bottom: 1.1rem;
}
.arch-seal svg { width: 22px; height: 22px; color: var(--gold-700); }
.arch-role { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--gold-700); margin-bottom: .3rem; }
.arch-card h3 {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: 1.55rem; font-weight: 700; color: var(--navy-900); margin-bottom: .6rem;
}
.arch-card p { font-size: .875rem; color: var(--text-muted); line-height: 1.7; flex: 1; }
.arch-latin {
  margin-top: 1.15rem; padding-top: .85rem; border-top: 1px solid var(--ivory-200);
  font-family: 'Cormorant Garamond', Georgia, serif; font-style: italic;
  font-size: .95rem; color: var(--navy-900);
}

/* ── FOUR VOICE PARTS ──────────────────────────────────────────── */
.voices-wrap { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; }
.voice-card {
  background: #fff; border: 1px solid var(--ivory-200); border-radius: var(--radius-lg);
  padding: 1.35rem 1.25rem; text-align: left;
  transition: border-color var(--dur-fast), box-shadow var(--dur-fast);
  position: relative;
}
.voice-card:hover, .voice-card.playing { border-color: var(--navy-900); box-shadow: var(--shadow); }
.voice-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: .85rem; }
.voice-mark {
  width: 38px; height: 38px; border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.25rem; font-weight: 700;
}
.voice-play-btn {
  width: 42px; height: 42px; border-radius: 50%;
  border: 1px solid var(--ivory-200); background: var(--ivory-50);
  color: var(--navy-900); display: flex; align-items: center; justify-content: center;
}
.voice-play-btn svg { width: 13px; height: 13px; }
.voice-card.playing .voice-play-btn { background: var(--navy-900); color: var(--gold-400); border-color: var(--navy-900); }
.voice-card h3 { font-size: 1rem; font-weight: 700; color: var(--navy-900); margin-bottom: .2rem; }
.voice-sub { display: block; font-size: .75rem; font-weight: 600; color: var(--gold-700); margin-bottom: .5rem; }
.voice-card p { font-size: .83rem; color: var(--text-muted); line-height: 1.6; }

/* ── SCHEDULE & ANNOUNCEMENTS ──────────────────────────────────── */
.feed-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.5rem; }
.ev-row {
  display: flex; align-items: center; gap: 1rem;
  padding: .95rem 0; border-bottom: 1px solid var(--ivory-200);
  width: 100%; text-align: left; cursor: pointer;
}
.ev-row:last-child { border-bottom: none; }
.ev-date-box {
  min-width: 56px; padding: .5rem .4rem;
  background: var(--ivory-100); border: 1px solid var(--ivory-200);
  border-radius: 10px; text-align: center; flex-shrink: 0;
}
.ev-date-box strong { display: block; font-size: 1.35rem; font-weight: 700; color: var(--navy-900); line-height: 1.05; font-variant-numeric: tabular-nums; }
.ev-date-box span   { display: block; font-size: .66rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-top: 2px; }
.ev-info { flex: 1; min-width: 0; }
.ev-info h4 { font-size: .95rem; font-weight: 700; color: var(--navy-900); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: .25rem; }
.ev-info p  { font-size: .8rem; color: var(--text-muted); margin-top: 2px; }

.ann-row { display: block; padding: .95rem 0; border-bottom: 1px solid var(--ivory-200); text-align: left; width: 100%; cursor: pointer; }
.ann-row:last-child { border-bottom: none; }
.ann-row h4 { font-size: .95rem; font-weight: 700; color: var(--navy-900); margin: .3rem 0 .2rem; }
.ann-row p  { font-size: .83rem; color: var(--text-muted); line-height: 1.55; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

/* ── JOIN CTA ──────────────────────────────────────────────────── */
.join-banner {
  position: relative; overflow: hidden;
  background: var(--navy-900);
  border-radius: var(--radius-xl);
  border: 1px solid rgba(198, 166, 106, .38);
  padding: 2.75rem;
  display: grid; grid-template-columns: 1.4fr auto; gap: 2rem; align-items: center;
}
.join-banner-art { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .13; pointer-events: none; }
.join-banner > *:not(.join-banner-art) { position: relative; z-index: 2; }
.join-banner h2 {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: clamp(1.75rem, 3vw, 2.3rem); font-weight: 700; color: #fff; margin-bottom: .5rem;
}
.join-banner p { font-size: .93rem; color: rgba(255, 255, 255, .82); line-height: 1.7; max-width: 560px; }

.feed-grid .card { min-width: 0; }
.feed-grid .card-header { flex-wrap: wrap; gap: .7rem; }
.feed-grid .card-title { font: 700 1.6rem/1.2 'Cormorant Garamond', Georgia, serif; }
@media (max-width: 960px) {
  .about-grid, .feed-grid, .arch-grid, .join-banner { grid-template-columns: 1fr; }
  .about-grid { gap: 1.8rem; }
  .voices-wrap { grid-template-columns: repeat(2, 1fr); }
  .join-banner { padding: 2rem 1.5rem; }
  .join-banner .btn { white-space: normal; }
}
@media (max-width: 640px) {
  .home-section { padding: 2.6rem 1rem 0; }
  .voices-wrap { grid-template-columns: 1fr; }
  .feed-grid .card-header { padding: 1rem; }
  .feed-grid .card-title { font-size: 1.35rem; }
}
</style>

<section class="hero" aria-labelledby="choir-title">
  <img src="/assets/images/angel-choir.webp" alt="Ba thiên thần cùng hát bên cuốn thánh ca"
       width="1983" height="793" class="hero-art" fetchpriority="high"/>
  <div class="hero-inner">
    <p class="hero-eyebrow">Giáo xứ Bắc Hòa</p>
    <h1 class="hero-title" id="choir-title">Ca Đoàn <span>Thiên Thần</span></h1>
    <p class="hero-subtitle">Cùng cộng đoàn dâng lời ca tiếng hát trong các Thánh lễ chiều tại nhà thờ Bắc Hòa.</p>
    <div class="hero-actions">
      <a href="/lich" class="btn btn-primary btn-lg"><i data-lucide="calendar-days"></i> Lịch sinh hoạt</a>
      <button type="button" class="listen" data-voice="all" aria-pressed="false">
        <span class="listen-icon"><i data-lucide="play"></i></span>
        <span class="listen-label">Nghe hòa âm</span>
      </button>
    </div>
    <p role="status" class="audio-message"></p>
  </div>
</section>

<div class="stats-wrap">
  <nav class="stats-grid" aria-label="Thông tin ca đoàn">
    <a class="stat-cell" href="#gioi-thieu">
      <i data-lucide="users"></i>
      <div><strong><?= $member_count !== null ? (int)$member_count . ' ca viên' : 'Ca đoàn' ?></strong><span>Giáo xứ Bắc Hòa</span></div>
    </a>
    <a class="stat-cell" href="#bon-be">
      <i data-lucide="music-4"></i>
      <div><strong>4 bè hòa ca</strong><span>Soprano · Alto · Tenor · Bass</span></div>
    </a>
    <a class="stat-cell" href="/lich?kind=rehearsal">
      <i data-lucide="calendar-clock"></i>
      <div><strong>Tập hát · <?= WeeklySchedule::TIMES['rehearsal']['time'] ?></strong><span><?= WeeklySchedule::label('rehearsal') ?></span></div>
    </a>
    <a class="stat-cell" href="/lich?kind=liturgy">
      <i data-lucide="church"></i>
      <div><strong>Hát lễ · <?= WeeklySchedule::TIMES['liturgy']['time'] ?></strong><span><?= WeeklySchedule::label('liturgy') ?></span></div>
    </a>
  </nav>
</div>

<section class="home-section">
  <?php if (empty($db_connected)): ?>
    <p class="alert alert-warning" role="status">Chưa tải được đầy đủ lịch và thông báo. <a href="/">Thử lại</a></p>
  <?php endif; ?>
  <div class="feed-grid">
    <!-- Lịch sắp tới -->
    <div class="card">
      <div class="card-header">
        <div class="card-title">
          <div class="icon-wrap" style="background:var(--navy-50);color:var(--navy-900)"><i data-lucide="calendar-days"></i></div>
          Lịch sắp tới
        </div>
        <a href="/lich" class="btn btn-ghost btn-xs">Xem tất cả <i data-lucide="arrow-right"></i></a>
      </div>
      <div class="card-body" style="padding:.5rem 1.5rem">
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
                <span>Th<?= $dt->format('m') ?></span>
              </div>
              <div class="ev-info">
                <span class="badge <?= $isLiturgy ? 'badge-navy' : 'badge-green' ?>"><?= $isLiturgy ? 'Phụng vụ' : 'Tập hát' ?></span>
                <?php if (!empty($ev['recurring'])): ?><span class="badge badge-gold">Định kỳ</span><?php endif; ?>
                <h4><?= htmlspecialchars($ev['title']) ?></h4>
                <p><?= $vnDay ?> · <?= $dt->format('H:i') ?><?= $ev['location'] ? ' · ' . htmlspecialchars($ev['location']) : '' ?></p>
              </div>
              <i data-lucide="chevron-right" style="width:16px;height:16px;color:var(--text-soft)"></i>
            </button>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Thông báo -->
    <div class="card">
      <div class="card-header">
        <div class="card-title">
          <div class="icon-wrap" style="background:var(--gold-50);color:var(--gold-700)"><i data-lucide="bell"></i></div>
          Thông báo mới nhất
          <?php if (($unread_count ?? 0) > 0): ?>
            <span class="badge badge-red"><?= $unread_count ?> mới</span>
          <?php endif; ?>
        </div>
        <a href="/hop-thu" class="btn btn-ghost btn-xs">Hộp thư <i data-lucide="arrow-right"></i></a>
      </div>
      <div class="card-body" style="padding:.5rem 1.5rem">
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
      <span class="sec-kicker">Về chúng tôi</span>
      <h2 class="sec-title">Sứ mạng của ca đoàn</h2>
      <p class="sec-desc">
        Ca Đoàn Thiên Thần trực thuộc <strong>Giáo xứ Bắc Hòa, Giáo hạt Phú Thịnh, Giáo phận Xuân Lộc</strong>. Với tâm tình <em>"Hát hay là cầu nguyện hai lần"</em>, ca đoàn quy tụ các bạn trẻ và anh chị em yêu thích thánh nhạc cùng nhau tập luyện nghiêm túc và phục vụ Thánh lễ mỗi tuần.
      </p>
      <div class="about-pillars">
        <div class="pillar-item">
          <div class="pillar-ic"><i data-lucide="sparkles"></i></div>
          <div>
            <strong>Phụng vụ trang nghiêm</strong>
            <p>Tuyển chọn và chuẩn bị bài hát đúng mùa phụng vụ, giúp cộng đoàn hiệp dâng Thánh lễ sốt sắng.</p>
          </div>
        </div>
        <div class="pillar-item">
          <div class="pillar-ic"><i data-lucide="heart-handshake"></i></div>
          <div>
            <strong>Hiệp thông &amp; Kỷ luật</strong>
            <p>Duy trì tập hát đều đặn vào <?= WeeklySchedule::summary('rehearsal') ?>, gắn kết tình huynh đệ và nâng đỡ nhau trong đời sống đức tin.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="home-section" id="bon-mang">
  <div class="sec-head center">
    <img class="patron-emblem" src="/assets/emblem.webp" width="80" height="80"
         loading="lazy" alt="Huy hiệu Ca Đoàn Thiên Thần"/>
    <span class="sec-kicker">Đấng Bảo Trợ</span>
    <h2 class="sec-title">Ba Tổng Lãnh Thiên Thần</h2>
    <p class="sec-desc">Ca đoàn nhận Ba Tổng Lãnh Thiên Thần làm bổn mạng, noi gương tinh thần sứ giả, trung tín và đồng hành.</p>
  </div>

  <div class="arch-grid">
    <article class="arch-card">
      <div class="arch-seal"><i data-lucide="feather"></i></div>
      <span class="arch-role">Sứ giả Tin Mừng</span>
      <h3>Thánh Gabriel</h3>
      <p>Biểu tượng cho lời ca loan báo Tin Mừng cứu độ, nhắc nhở mỗi ca viên cất tiếng hát với tâm hồn thanh sạch và lòng hân hoan.</p>
      <div class="arch-latin">Fortitudo Dei — Sức mạnh của Thiên Chúa</div>
    </article>

    <article class="arch-card">
      <div class="arch-seal"><i data-lucide="shield"></i></div>
      <span class="arch-role">Đấng Bảo Trợ Kiên Trung</span>
      <h3>Thánh Michael</h3>
      <p>Gương mẫu lòng trung tín và sự vững vàng trong đức tin, gìn giữ ca đoàn luôn hiệp nhất và bền bỉ trong sứ vụ phụng vụ.</p>
      <div class="arch-latin">Quis ut Deus — Ai bằng Thiên Chúa</div>
    </article>

    <article class="arch-card">
      <div class="arch-seal"><i data-lucide="heart"></i></div>
      <span class="arch-role">Thiên Thần Đồng Hành</span>
      <h3>Thánh Raphael</h3>
      <p>Đồng hành và nâng đỡ cộng đoàn trên hành trình đức tin, đem lại sự bình an và chữa lành tâm hồn qua từng cung bậc thánh ca.</p>
      <div class="arch-latin">Medicina Dei — Phương dược của Thiên Chúa</div>
    </article>
  </div>
</section>

<section class="home-section" id="bon-be">
  <div class="sec-head" style="display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;flex-wrap:wrap">
    <div>
      <span class="sec-kicker">Cơ cấu hợp xướng</span>
      <h2 class="sec-title">Bốn Bè Hòa Ca</h2>
      <p class="sec-desc">Nghe hòa âm mô phỏng, rồi chọn từng bè để nghe riêng phần giai điệu của bè ấy.</p>
    </div>
    <button type="button" class="btn btn-outline btn-sm" data-voice="all" aria-pressed="false">
      <i data-lucide="play"></i> <span class="listen-label">Nghe cả bốn bè</span>
    </button>
  </div>

  <p class="audio-message" role="status"></p>
  <div class="voices-wrap">
    <div class="voice-card" id="vc-soprano">
      <div class="voice-head">
        <div class="voice-mark" style="background:#F9EDF2;color:#9E3B62">S</div>
        <button type="button" class="voice-play-btn" data-voice="soprano" aria-pressed="false" aria-label="Nghe bè Soprano"><i data-lucide="play"></i></button>
      </div>
      <h3>Soprano</h3>
      <span class="voice-sub">Nữ cao · Âm vực C4 – A5</span>
      <p>Đảm nhận giai điệu chính, mang lại sự trong sáng và bay bổng cho tác phẩm hợp xướng.</p>
    </div>

    <div class="voice-card" id="vc-alto">
      <div class="voice-head">
        <div class="voice-mark" style="background:#EFEBF8;color:#5B4B8A">A</div>
        <button type="button" class="voice-play-btn" data-voice="alto" aria-pressed="false" aria-label="Nghe bè Alto"><i data-lucide="play"></i></button>
      </div>
      <h3>Alto</h3>
      <span class="voice-sub">Nữ trầm · Âm vực F3 – D5</span>
      <p>Chất giọng ấm áp, dày dặn, tạo nền hòa âm mượt mà kết nối giữa bè cao và bè trầm.</p>
    </div>

    <div class="voice-card" id="vc-tenor">
      <div class="voice-head">
        <div class="voice-mark" style="background:#E9F0F8;color:#2B5584">T</div>
        <button type="button" class="voice-play-btn" data-voice="tenor" aria-pressed="false" aria-label="Nghe bè Tenor"><i data-lucide="play"></i></button>
      </div>
      <h3>Tenor</h3>
      <span class="voice-sub">Nam cao · Âm vực C3 – G4</span>
      <p>Giọng nam vang sáng, uyển chuyển, đem lại điểm nhấn trang trọng cho các câu xướng đáp.</p>
    </div>

    <div class="voice-card" id="vc-bass">
      <div class="voice-head">
        <div class="voice-mark" style="background:#E8F3EE;color:#26684E">B</div>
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
    <img src="/assets/images/sacred-music-banner.svg?v=20261209" alt="" class="join-banner-art" aria-hidden="true"/>
    <div>
      <h2>Đồng hành cùng Ca Đoàn Thiên Thần</h2>
      <p>
        Nếu bạn yêu mến thánh nhạc và mong muốn góp tiếng hát phục vụ cộng đoàn Giáo xứ Bắc Hòa, hãy gửi đơn đăng ký trực tuyến hoặc đến tham dự buổi tập hát vào <?= WeeklySchedule::summary('rehearsal') ?> tại Nhà thờ Bắc Hòa.
      </p>
    </div>
    <div style="display:flex;gap:.75rem;flex-wrap:wrap">
      <a href="/gia-nhap" class="btn btn-gold btn-lg"><i data-lucide="file-text"></i> Đăng ký gia nhập</a>
      <?php if (empty($session_user['user_id'])): ?>
        <a href="/login" class="btn btn-glass btn-lg">Đăng nhập</a>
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
    html += `<div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--gold-700);margin-bottom:.6rem">Phiếu bài hát phụng vụ</div><div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem">`;
    for (const [k, v] of Object.entries(ev.songs)) {
      html += `<div style="padding:.55rem .75rem;background:var(--ivory-50);border:1px solid var(--ivory-200);border-radius:8px">
        <div style="font-size:.68rem;font-weight:700;color:var(--text-soft);text-transform:uppercase">${esc(k)}</div>
        <div style="font-size:.84rem;font-weight:600;color:${v ? 'var(--navy-900)' : 'var(--text-soft)'}">${esc(v || 'Chưa cập nhật')}</div>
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
  document.getElementById('homeModal').style.display = 'flex';
}
function closeHomeModal() { document.getElementById('homeModal').close(); }
</script>
