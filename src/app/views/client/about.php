<section class="home-section" id="gioi-thieu">
  <div class="about-grid">
    <figure class="about-art">
      <img src="/assets/images/singing-angels.jpg" width="795" height="1300"
           alt="Các thiên thần mặc áo lễ cùng cất tiếng hát bên sách nhạc"/>
      <figcaption>
        <a href="https://commons.wikimedia.org/wiki/File:Jan_van_Eyck_-_The_Ghent_Altarpiece_-_Singing_Angels_(detail)_-_WGA07641.jpg">Singing Angels</a> (trích đoạn) · Jan van Eyck
      </figcaption>
    </figure>
    <div>
      <h1 class="sec-title">Về ca đoàn</h1>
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

<script defer src="/assets/harmony.js?v=20261216"></script>
