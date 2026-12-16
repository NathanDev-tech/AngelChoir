<?php
$vnDays = ['Chúa Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
?>
<style>
/* ── HERO SECTION ──────────────────────────────────────────────── */
.hero {
  position: relative;
  overflow: hidden;
  background: var(--navy-900);
  padding: clamp(3.5rem, 7vw, 6rem) 0 5.75rem;
}
.hero-art {
  position: absolute; inset: 0; width: 100%; height: 100%;
  object-fit: cover; opacity: .56; pointer-events: none;
}
.hero-scrim {
  position: absolute; inset: 0;
  background:
    radial-gradient(ellipse at 79% 42%, rgba(198, 166, 106, .16), transparent 56%),
    linear-gradient(105deg, rgba(14, 26, 43, .94), rgba(14, 26, 43, .46));
  pointer-events: none;
}
.hero-inner {
  position: relative; z-index: 2;
  max-width: 1180px; margin: 0 auto; padding: 0 1.5rem;
  display: grid; grid-template-columns: minmax(0, 1.14fr) minmax(0, 1fr);
  gap: clamp(1.75rem, 5vw, 4.5rem); align-items: center;
}
.hero-eyebrow {
  display: inline-flex; align-items: center; gap: .5rem;
  padding: .38rem .95rem;
  border: 1px solid rgba(198, 166, 106, .45);
  border-radius: var(--radius-full);
  background: rgba(23, 40, 63, .6);
  color: var(--gold-400);
  font-size: .72rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase;
  margin-bottom: 1.25rem;
}
.hero-eyebrow svg { width: 13px; height: 13px; }
.hero-title {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: clamp(2.65rem, 5.2vw, 4.4rem);
  font-weight: 700;
  color: #fff;
  line-height: 1.05;
  letter-spacing: .01em;
  margin-bottom: 1.15rem;
}
.hero-title span { color: var(--gold-500); display: block; }
.hero-subtitle {
  font-size: 1rem;
  color: rgba(255, 255, 255, .82);
  line-height: 1.75;
  max-width: 560px;
  margin-bottom: 2rem;
}
.hero-actions { display: flex; gap: .85rem; flex-wrap: wrap; }

.hero-figure {
  min-width: 0;
  margin: 0;
}
.hero-painting {
  padding: .45rem;
  background: rgba(198, 166, 106, .09);
  border: 1px solid rgba(198, 166, 106, .52);
  border-radius: var(--radius-xl);
  box-shadow: 0 18px 42px rgba(4, 11, 24, .42);
}
.hero-painting img {
  width: 100%; height: auto;
  aspect-ratio: 6 / 5;
  object-fit: cover; object-position: center top;
  border-radius: calc(var(--radius-xl) - .45rem);
  background: var(--navy-900);
}
.hero-caption {
  margin: .75rem .45rem 0;
  color: var(--gold-400);
  font-size: .78rem;
}
.hero-caption a {
  color: inherit;
  text-decoration: underline;
  text-underline-offset: .2em;
}

/* ── STATS STRIP ───────────────────────────────────────────────── */
.stats-wrap { max-width: 1180px; margin: -2.5rem auto 0; padding: 0 1.5rem; position: relative; z-index: 10; }
.stats-grid {
  background: #fff;
  border: 1px solid var(--ivory-200);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow-md);
  display: grid; grid-template-columns: repeat(4, 1fr);
}
.stat-cell {
  padding: 1.35rem 1.4rem;
  border-right: 1px solid var(--ivory-200);
  display: flex; align-items: center; gap: .9rem;
}
.stat-cell:last-child { border-right: none; }
.stat-ic {
  width: 44px; height: 44px; border-radius: 11px;
  background: var(--ivory-100); border: 1px solid var(--ivory-200);
  color: var(--navy-900);
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.stat-ic svg { width: 20px; height: 20px; color: var(--gold-700); }
.stat-cell strong { display: block; font-size: 1.1rem; font-weight: 700; color: var(--navy-900); line-height: 1.25; }
.stat-cell span   { display: block; font-size: .78rem; color: var(--text-muted); margin-top: 2px; }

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
.about-grid {
  display: grid; grid-template-columns: 1fr 1.15fr; gap: 2.5rem; align-items: center;
  background: #fff; border: 1px solid var(--ivory-200); border-radius: var(--radius-xl);
  padding: 2.25rem; box-shadow: var(--shadow-xs);
}
.about-art img { width: 100%; border-radius: var(--radius-lg); border: 1px solid var(--ivory-200); }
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
  width: 30px; height: 30px; border-radius: 50%;
  border: 1px solid var(--ivory-200); background: var(--ivory-50);
  color: var(--navy-900); display: flex; align-items: center; justify-content: center;
}
.voice-play-btn svg { width: 13px; height: 13px; }
.voice-card.playing .voice-play-btn { background: var(--navy-900); color: var(--gold-400); border-color: var(--navy-900); }
.voice-card h3 { font-size: 1rem; font-weight: 700; color: var(--navy-900); margin-bottom: .2rem; }
.voice-sub { display: block; font-size: .75rem; font-weight: 600; color: var(--gold-700); margin-bottom: .5rem; }
.voice-card p { font-size: .83rem; color: var(--text-muted); line-height: 1.6; }

/* ── SCHEDULE & ANNOUNCEMENTS ──────────────────────────────────── */
.feed-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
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
.join-banner-art { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .75; pointer-events: none; }
.join-banner > *:not(.join-banner-art) { position: relative; z-index: 2; }
.join-banner h2 {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: clamp(1.75rem, 3vw, 2.3rem); font-weight: 700; color: #fff; margin-bottom: .5rem;
}
.join-banner p { font-size: .93rem; color: rgba(255, 255, 255, .82); line-height: 1.7; max-width: 560px; }

@media (max-width: 1024px) {
  .stats-grid { grid-template-columns: repeat(2, 1fr); }
  .stat-cell:nth-child(2) { border-right: none; }
  .stat-cell:nth-child(1), .stat-cell:nth-child(2) { border-bottom: 1px solid var(--ivory-200); }
  .about-grid, .feed-grid { grid-template-columns: 1fr; }
  .arch-grid { grid-template-columns: 1fr; }
  .voices-wrap { grid-template-columns: repeat(2, 1fr); }
  .join-banner { grid-template-columns: 1fr; padding: 2rem 1.5rem; }
}
@media (max-width: 760px) {
  .hero-inner { grid-template-columns: 1fr; max-width: 580px; }
  .hero-scrim {
    background: linear-gradient(165deg, rgba(14, 26, 43, .96), rgba(14, 26, 43, .65));
  }
}
@media (max-width: 640px) {
  .hero { padding: 3.25rem 0 4.25rem; }
  .hero-inner { padding: 0 1rem; }
  .stats-wrap { padding: 0 1rem; margin-top: -1.75rem; }
  .home-section { padding: 3rem 1rem 0; }
  .stats-grid, .voices-wrap { grid-template-columns: 1fr; }
  .stat-cell { border-right: none; border-bottom: 1px solid var(--ivory-200); }
  .stat-cell:last-child { border-bottom: none; }
  .about-grid { padding: 1.35rem; }
}
</style>

<!-- 1. HERO SECTION -->
<section class="hero" aria-label="Giới thiệu Ca Đoàn Thiên Thần">
  <img src="/assets/images/hero-sanctuary.svg?v=20261209" alt="" class="hero-art" aria-hidden="true"/>
  <div class="hero-scrim" aria-hidden="true"></div>

  <div class="hero-inner">
    <div>
      <div class="hero-eyebrow">
        <i data-lucide="church"></i>
        Giáo xứ Bắc Hòa · Giáo hạt Phú Thịnh · Giáo phận Xuân Lộc
      </div>
      <h1 class="hero-title">
        CA ĐOÀN <span>THIÊN THẦN</span>
      </h1>
      <p class="hero-subtitle">
        Hiệp thông phụng sự Thiên Chúa qua âm nhạc và thánh ca phụng vụ, nâng tâm hồn cộng đoàn lên cùng Chúa trong từng Thánh lễ tại Nhà thờ Bắc Hòa.
      </p>
      <div class="hero-actions">
        <a href="#gioi-thieu" class="btn btn-glass btn-lg"><i data-lucide="compass"></i> Khám phá ca đoàn</a>
        <a href="/gia-nhap" class="btn btn-gold btn-lg"><i data-lucide="music-4"></i> Gia nhập ca đoàn</a>
      </div>
    </div>

    <figure class="hero-figure">
      <div class="hero-painting">
        <img src="/assets/images/singing-angels.jpg" width="795" height="1300"
             fetchpriority="high" alt="Các thiên thần mặc áo lễ cùng cất tiếng hát bên sách nhạc"/>
      </div>
      <figcaption class="hero-caption">
        <a href="https://commons.wikimedia.org/wiki/File:Jan_van_Eyck_-_The_Ghent_Altarpiece_-_Singing_Angels_(detail)_-_WGA07641.jpg">Singing Angels</a> (trích đoạn) · Jan van Eyck
      </figcaption>
    </figure>
  </div>
</section>

<!-- 2. THỐNG KÊ -->
<div class="stats-wrap">
  <div class="stats-grid" role="region" aria-label="Thông tin tổng quan ca đoàn">
    <div class="stat-cell">
      <div class="stat-ic"><i data-lucide="users"></i></div>
      <div>
        <strong class="tabular-nums"><?= $member_count !== null ? htmlspecialchars((string)$member_count) . ' Ca viên' : 'Đang cập nhật' ?></strong>
        <span>Thành viên trong danh sách</span>
      </div>
    </div>
    <div class="stat-cell">
      <div class="stat-ic"><i data-lucide="music-4"></i></div>
      <div>
        <strong>4 Bè hát</strong>
        <span>Soprano · Alto · Tenor · Bass</span>
      </div>
    </div>
    <div class="stat-cell">
      <div class="stat-ic"><i data-lucide="calendar-clock"></i></div>
      <div>
        <strong>Thứ Bảy · 19:00</strong>
        <span>Tập hát định kỳ hàng tuần</span>
      </div>
    </div>
    <div class="stat-cell">
      <div class="stat-ic"><i data-lucide="church"></i></div>
      <div>
        <strong>Chúa Nhật · 05:00 &amp; 09:00</strong>
        <span>
          <?php if ($upcoming_count !== null || $announcement_count !== null): ?>
            <?= (int)($upcoming_count ?? 0) ?> lịch sắp tới · <?= (int)($announcement_count ?? 0) ?> thông báo
          <?php else: ?>
            Nhà thờ Bắc Hòa, Xuân Lộc
          <?php endif; ?>
        </span>
      </div>
    </div>
  </div>
</div>

<!-- 3. GIỚI THIỆU CA ĐOÀN -->
<section class="home-section" id="gioi-thieu">
  <div class="about-grid">
    <div class="about-art">
      <img src="/assets/images/choir-voices.svg?v=20261209" alt="Minh họa sách thánh ca và bốn bè hòa âm"/>
    </div>
    <div>
      <span class="sec-kicker">Về chúng tôi</span>
      <h2 class="sec-title">Sứ mạng &amp; Tinh thần phục vụ</h2>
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
            <p>Duy trì tập hát đều đặn tối Thứ Bảy lúc 19:00, gắn kết tình huynh đệ và nâng đỡ nhau trong đời sống đức tin.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 4. BA TỔNG LÃNH THIÊN THẦN -->
<section class="home-section" id="bon-mang">
  <div class="sec-head center">
    <img class="patron-emblem" src="/assets/logo.png" width="80" height="80"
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

<!-- 5. BỐN BÈ HÁT -->
<section class="home-section" id="bon-be">
  <div class="sec-head" style="display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;flex-wrap:wrap">
    <div>
      <span class="sec-kicker">Cơ cấu hợp xướng</span>
      <h2 class="sec-title">Bốn Bè Hòa Ca</h2>
      <p class="sec-desc">Mỗi chất giọng là một phần không thể thiếu để tạo nên sự hòa quyện trọn vẹn.</p>
    </div>
    <button type="button" class="btn btn-outline btn-sm" onclick="playFullChord()">
      <i data-lucide="volume-2"></i> Nghe hòa âm 4 bè
    </button>
  </div>

  <div class="voices-wrap">
    <div class="voice-card" id="vc-soprano">
      <div class="voice-head">
        <div class="voice-mark" style="background:#F9EDF2;color:#9E3B62">S</div>
        <button type="button" class="voice-play-btn" onclick="playVoice(523.25, 'vc-soprano')" aria-label="Nghe nốt Soprano"><i data-lucide="play"></i></button>
      </div>
      <h3>Soprano</h3>
      <span class="voice-sub">Nữ cao · Âm vực C4 – A5</span>
      <p>Đảm nhận giai điệu chính, mang lại sự trong sáng và bay bổng cho tác phẩm hợp xướng.</p>
    </div>

    <div class="voice-card" id="vc-alto">
      <div class="voice-head">
        <div class="voice-mark" style="background:#EFEBF8;color:#5B4B8A">A</div>
        <button type="button" class="voice-play-btn" onclick="playVoice(329.63, 'vc-alto')" aria-label="Nghe nốt Alto"><i data-lucide="play"></i></button>
      </div>
      <h3>Alto</h3>
      <span class="voice-sub">Nữ trầm · Âm vực F3 – D5</span>
      <p>Chất giọng ấm áp, dầy dặn, tạo nền hòa âm mượt mà kết nối giữa bè cao và bè trầm.</p>
    </div>

    <div class="voice-card" id="vc-tenor">
      <div class="voice-head">
        <div class="voice-mark" style="background:#E9F0F8;color:#2B5584">T</div>
        <button type="button" class="voice-play-btn" onclick="playVoice(261.63, 'vc-tenor')" aria-label="Nghe nốt Tenor"><i data-lucide="play"></i></button>
      </div>
      <h3>Tenor</h3>
      <span class="voice-sub">Nam cao · Âm vực C3 – G4</span>
      <p>Giọng nam vang sáng, uyển chuyển, đem lại điểm nhấn trang trọng cho các câu xướng đáp.</p>
    </div>

    <div class="voice-card" id="vc-bass">
      <div class="voice-head">
        <div class="voice-mark" style="background:#E8F3EE;color:#26684E">B</div>
        <button type="button" class="voice-play-btn" onclick="playVoice(130.81, 'vc-bass')" aria-label="Nghe nốt Bass"><i data-lucide="play"></i></button>
      </div>
      <h3>Bass</h3>
      <span class="voice-sub">Nam trầm · Âm vực E2 – E4</span>
      <p>Trụ cột vững chãi của toàn ca đoàn, giữ nhịp điệu và chiều sâu trầm hùng cho bản thánh ca.</p>
    </div>
  </div>
</section>

<!-- 6 & 7. LỊCH SINH HOẠT SẮP TỚI + THÔNG BÁO MỚI NHẤT -->
<section class="home-section">
  <div class="feed-grid">
    <!-- Lịch sắp tới -->
    <div class="card">
      <div class="card-header">
        <div class="card-title">
          <div class="icon-wrap" style="background:var(--navy-50);color:var(--navy-900)"><i data-lucide="calendar-days"></i></div>
          Lịch sinh hoạt sắp tới
        </div>
        <a href="/lich" class="btn btn-ghost btn-xs">Xem tất cả <i data-lucide="arrow-right"></i></a>
      </div>
      <div class="card-body" style="padding:.5rem 1.5rem">
        <?php if (empty($upcoming_events)): ?>
          <div class="empty-state" style="margin:.85rem 0;padding:2.25rem 1rem">
            <div class="empty-icon"><i data-lucide="calendar"></i></div>
            <h4>Hiện chưa có lịch mới được đăng</h4>
            <p>Lịch cố định hàng tuần: Tập hát Thứ Bảy 19:00 · Thánh lễ Chúa Nhật 05:00 &amp; 09:00.</p>
          </div>
        <?php else: ?>
          <?php foreach ($upcoming_events as $ev):
            $dt = new DateTime($ev['starts_at']);
            $vnDay = $vnDays[(int)$dt->format('w')];
            $isLiturgy = $ev['kind'] === 'liturgy';
            $evPayload = htmlspecialchars(json_encode([
              'title'      => $ev['title'],
              'kind'       => $isLiturgy ? 'Phụng vụ' : 'Tập hát',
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
                <h4><?= htmlspecialchars($ev['title']) ?></h4>
                <p><?= $vnDay ?> · <?= $dt->format('H:i') ?><?= $ev['location'] ? ' · ' . htmlspecialchars($ev['location']) : '' ?></p>
              </div>
              <i data-lucide="chevron-right" style="width:16px;height:16px;color:var(--text-soft)"></i>
            </button>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <div class="card-footer">
        <a href="/lich" class="btn btn-outline btn-sm w-full"><i data-lucide="calendar-days"></i> Xem toàn bộ lịch</a>
      </div>
    </div>

    <!-- Thông báo mới nhất -->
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
            <h4>Chưa có thông báo mới</h4>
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
      <div class="card-footer">
        <a href="/hop-thu" class="btn btn-outline btn-sm w-full"><i data-lucide="inbox"></i> Xem tất cả thông báo</a>
      </div>
    </div>
  </div>
</section>

<!-- 8. KÊU GỌI GIA NHẬP -->
<section class="home-section">
  <div class="join-banner">
    <img src="/assets/images/sacred-music-banner.svg?v=20261209" alt="" class="join-banner-art" aria-hidden="true"/>
    <div>
      <h2>Đồng hành cùng Ca Đoàn Thiên Thần</h2>
      <p>
        Nếu bạn yêu mến thánh nhạc và mong muốn góp tiếng hát phục vụ cộng đoàn Giáo xứ Bắc Hòa, hãy gửi đơn đăng ký trực tuyến hoặc đến tham dự buổi tập hát tối Thứ Bảy lúc 19:00 tại Nhà thờ Bắc Hòa.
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
<div id="homeModal" class="modal-overlay" style="display:none" onclick="if(event.target===this)closeHomeModal()">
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
</div>

<script>
let audioCtx = null;
function playTone(freq, delay = 0, duration = 1.0) {
  const Ctx = window.AudioContext || window.webkitAudioContext;
  if (!Ctx) return;
  if (!audioCtx) audioCtx = new Ctx();
  if (audioCtx.state === 'suspended') audioCtx.resume();
  const now = audioCtx.currentTime + delay;
  const osc = audioCtx.createOscillator();
  const gain = audioCtx.createGain();
  osc.type = 'sine';
  osc.frequency.setValueAtTime(freq, now);
  gain.gain.setValueAtTime(0.0001, now);
  gain.gain.exponentialRampToValueAtTime(0.11, now + 0.08);
  gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);
  osc.connect(gain);
  gain.connect(audioCtx.destination);
  osc.start(now);
  osc.stop(now + duration);
}
function playVoice(freq, id) {
  document.querySelectorAll('.voice-card').forEach(c => c.classList.remove('playing'));
  const card = document.getElementById(id);
  card?.classList.add('playing');
  playTone(freq, 0, 1.15);
  setTimeout(() => card?.classList.remove('playing'), 1150);
}
function playFullChord() {
  const ids = ['vc-bass', 'vc-tenor', 'vc-alto', 'vc-soprano'];
  ids.forEach(id => document.getElementById(id)?.classList.add('playing'));
  [130.81, 261.63, 329.63, 523.25].forEach((f, i) => playTone(f, i * 0.14, 1.5));
  setTimeout(() => ids.forEach(id => document.getElementById(id)?.classList.remove('playing')), 1500);
}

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
  document.getElementById('homeModal').style.display = 'flex';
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
function closeHomeModal() { document.getElementById('homeModal').style.display = 'none'; }
</script>
