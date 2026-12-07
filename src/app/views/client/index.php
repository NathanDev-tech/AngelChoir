<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <meta name="description" content="Ca Đoàn Thiên Thần — Giáo xứ Bắc Hòa, Giáo hạt Phú Thịnh, Giáo phận Xuân Lộc"/>
  <title><?= htmlspecialchars($page_title ?? 'Ca Đoàn Thiên Thần') ?> — Ca Đoàn Thiên Thần</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

  <!-- Design System -->
  <link rel="stylesheet" href="/assets/design-system.css?v=20261207"/>

  <style>
    /* ── CLIENT SHELL ─────────────────────────────────────────── */
    body {
      background-color: var(--ivory-50);
      background-image: url('/assets/images/client-bg.svg?v=20261207');
      background-size: cover;
      background-position: center top;
      background-attachment: fixed;
    }

    /* Sticky Frosted Midnight Header */
    .site-header {
      position: sticky;
      top: 0;
      z-index: 200;
      background: rgba(8, 17, 38, .92);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid rgba(221, 161, 59, .22);
      transition: background var(--dur) var(--ease), box-shadow var(--dur) var(--ease);
    }
    .site-header.scrolled {
      background: rgba(8, 17, 38, .98);
      box-shadow: 0 10px 30px rgba(5, 9, 20, .25);
    }
    .site-header .inner {
      display: flex;
      align-items: center;
      gap: 1.25rem;
      height: 70px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 1.5rem;
    }
    .site-logo {
      display: flex;
      align-items: center;
      gap: .75rem;
      flex-shrink: 0;
      text-decoration: none;
    }
    .site-logo img, .site-logo .logo-fallback {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid rgba(244, 190, 94, .5);
      box-shadow: 0 0 0 3px rgba(244, 190, 94, .1);
    }
    .site-logo .logo-fallback {
      display: none;
      background: linear-gradient(135deg, var(--navy-800), var(--navy-900));
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      color: var(--gold-400);
    }
    .site-logo-text strong {
      display: block;
      font-size: .95rem;
      font-weight: 700;
      color: #fff;
      line-height: 1.15;
      font-family: 'Playfair Display', serif;
      letter-spacing: .01em;
    }
    .site-logo-text small {
      display: block;
      font-size: .68rem;
      color: rgba(255, 255, 255, .55);
      font-weight: 500;
      margin-top: 2px;
    }

    /* Navigation */
    .site-nav {
      display: flex;
      align-items: center;
      gap: .25rem;
      flex: 1;
      justify-content: center;
    }
    .nav-link {
      display: inline-flex;
      align-items: center;
      gap: .45rem;
      padding: .5rem .9rem;
      border-radius: var(--radius-full);
      font-size: .825rem;
      font-weight: 500;
      color: rgba(255, 255, 255, .74);
      transition: all var(--dur-fast) var(--ease);
      position: relative;
      text-decoration: none;
      white-space: nowrap;
    }
    .nav-link svg { width: 15px; height: 15px; }
    .nav-link:hover { color: #fff; background: rgba(255, 255, 255, .09); }
    .nav-link.active {
      color: var(--gold-400);
      background: rgba(244, 190, 94, .12);
      font-weight: 600;
    }
    .nav-link.active::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 50%;
      transform: translateX(-50%);
      width: 18px;
      height: 2px;
      background: var(--gold-400);
      border-radius: var(--radius-full);
    }
    .nav-badge {
      background: #EF4444;
      color: #fff;
      font-size: .62rem;
      font-weight: 700;
      padding: .15rem .42rem;
      border-radius: var(--radius-full);
      line-height: 1;
      min-width: 17px;
      text-align: center;
    }

    /* Header Actions & User Dropdown */
    .header-actions {
      display: flex;
      align-items: center;
      gap: .6rem;
      flex-shrink: 0;
    }
    .client-user-wrap { position: relative; }
    .header-user {
      display: flex;
      align-items: center;
      gap: .55rem;
      padding: .35rem .75rem .35rem .4rem;
      border-radius: var(--radius-full);
      background: rgba(255, 255, 255, .08);
      border: 1px solid rgba(255, 255, 255, .14);
      cursor: pointer;
      transition: all var(--dur-fast);
    }
    .header-user:hover { background: rgba(255, 255, 255, .14); border-color: rgba(244, 190, 94, .4); }
    .header-user .avatar {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--gold-600), var(--gold-400));
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: .72rem;
      font-weight: 700;
    }
    .header-user span {
      font-size: .8rem;
      color: rgba(255, 255, 255, .92);
      font-weight: 600;
      max-width: 120px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
    .client-dropdown {
      position: absolute;
      top: calc(100% + 10px);
      right: 0;
      width: 230px;
      background: #fff;
      border: 1px solid var(--ivory-200);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-lg);
      z-index: 300;
      overflow: hidden;
      opacity: 0;
      visibility: hidden;
      transform: translateY(-6px);
      transition: all var(--dur-fast) var(--ease);
    }
    .client-dropdown.open { opacity: 1; visibility: visible; transform: translateY(0); }
    .cd-header { padding: .85rem 1rem; background: var(--ivory-50); border-bottom: 1px solid var(--slate-100); }
    .cd-header strong { display: block; font-size: .85rem; color: var(--slate-900); }
    .cd-header small { display: block; font-size: .72rem; color: var(--slate-500); overflow: hidden; text-overflow: ellipsis; }
    .cd-item {
      display: flex;
      align-items: center;
      gap: .6rem;
      padding: .65rem 1rem;
      font-size: .825rem;
      font-weight: 500;
      color: var(--slate-700);
      transition: background var(--dur-fast);
    }
    .cd-item svg { width: 15px; height: 15px; color: var(--slate-400); }
    .cd-item:hover { background: var(--ivory-50); color: var(--navy-900); }
    .cd-divider { height: 1px; background: var(--slate-100); }
    .cd-danger { color: var(--danger-600); }
    .cd-danger svg { color: var(--danger-600); }
    .cd-danger:hover { background: var(--danger-50); }

    /* Mobile menu button */
    .mobile-menu-btn {
      display: none;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      border-radius: var(--radius);
      background: rgba(255, 255, 255, .08);
      border: 1px solid rgba(255, 255, 255, .14);
      color: #fff;
      cursor: pointer;
    }
    .mobile-menu-btn svg { width: 20px; height: 20px; }

    /* Main */
    .site-main { min-height: calc(100vh - 70px - 340px); }

    /* ── FOOTER ─────────────────────────────────────────────── */
    .site-footer {
      background: var(--navy-950);
      color: var(--slate-400);
      border-top: 1px solid rgba(221, 161, 59, .2);
      padding: 3.75rem 0 0;
      margin-top: 5rem;
    }
    .footer-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 1.5rem;
    }
    .footer-grid {
      display: grid;
      grid-template-columns: 2.1fr 1fr 1fr 1fr;
      gap: 2.5rem;
      padding-bottom: 3rem;
      border-bottom: 1px solid rgba(255, 255, 255, .07);
    }
    .footer-brand .logo-row {
      display: flex;
      align-items: center;
      gap: .8rem;
      margin-bottom: 1rem;
    }
    .footer-brand .logo-row img {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      border: 2px solid rgba(244, 190, 94, .4);
      object-fit: cover;
    }
    .footer-brand .logo-row strong {
      display: block;
      color: #fff;
      font-size: 1rem;
      font-weight: 700;
      font-family: 'Playfair Display', serif;
      line-height: 1.2;
    }
    .footer-brand .logo-row small {
      display: block;
      font-size: .7rem;
      color: var(--slate-400);
      margin-top: 2px;
    }
    .footer-brand p { font-size: .82rem; line-height: 1.7; color: var(--slate-400); max-width: 300px; }
    .footer-schedule {
      margin-top: 1.25rem;
      padding: .9rem 1.05rem;
      background: rgba(255, 255, 255, .04);
      border: 1px solid rgba(255, 255, 255, .08);
      border-radius: var(--radius);
      font-size: .8rem;
    }
    .footer-schedule .schedule-row {
      display: flex;
      align-items: center;
      gap: .55rem;
      color: rgba(255, 255, 255, .78);
      padding: .25rem 0;
    }
    .footer-schedule .schedule-row svg { width: 14px; height: 14px; color: var(--gold-400); flex-shrink: 0; }
    .footer-col h4 {
      font-size: .72rem;
      font-weight: 700;
      color: var(--gold-400);
      text-transform: uppercase;
      letter-spacing: .1em;
      margin-bottom: 1rem;
    }
    .footer-col a {
      display: flex;
      align-items: center;
      gap: .45rem;
      font-size: .825rem;
      color: var(--slate-400);
      padding: .35rem 0;
      transition: color var(--dur-fast), transform var(--dur-fast);
      text-decoration: none;
    }
    .footer-col a:hover { color: #fff; transform: translateX(2px); }
    .footer-col a svg { width: 14px; height: 14px; color: var(--slate-500); }
    .footer-col a:hover svg { color: var(--gold-400); }
    .footer-bottom {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 1.35rem 0;
      font-size: .78rem;
      color: var(--slate-500);
    }
    .footer-bottom .cross-icon { color: var(--gold-400); margin: 0 .25rem; }
    .footer-motto { font-family: 'Playfair Display', serif; font-style: italic; color: rgba(244, 190, 94, .75); }

    /* ── RESPONSIVE ─────────────────────────────────────────── */
    @media (max-width: 1024px) {
      .footer-grid { grid-template-columns: 1fr 1fr; gap: 2rem; }
      .footer-brand { grid-column: 1 / -1; }
    }
    @media (max-width: 840px) {
      .site-nav {
        display: none;
        position: absolute;
        top: 70px;
        left: 0;
        right: 0;
        flex-direction: column;
        align-items: stretch;
        padding: .875rem 1.25rem 1.25rem;
        background: rgba(8, 17, 38, .98);
        backdrop-filter: blur(18px);
        border-bottom: 1px solid rgba(221, 161, 59, .22);
        gap: .25rem;
        box-shadow: var(--shadow-lg);
      }
      .site-nav.open { display: flex; }
      .nav-link { width: 100%; padding: .75rem 1rem; border-radius: var(--radius); }
      .nav-link.active::after { display: none; }
      .mobile-menu-btn { display: flex; }
      .header-user span, .header-user .chevron { display: none; }
      .header-user { padding: .35rem; }
    }
    @media (max-width: 640px) {
      .footer-grid { grid-template-columns: 1fr; gap: 1.75rem; }
      .footer-bottom { flex-direction: column; gap: .5rem; text-align: center; }
      .site-footer { margin-top: 3.5rem; }
    }
  </style>
</head>
<body>

<!-- ── HEADER ───────────────────────────────────────────────── -->
<header class="site-header" id="siteHeader">
  <div class="inner">
    <a href="/" class="site-logo" aria-label="Ca Đoàn Thiên Thần">
      <img src="/assets/logo.png" alt="Logo Ca Đoàn Thiên Thần" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"/>
      <div class="logo-fallback">✝</div>
      <div class="site-logo-text">
        <strong>Ca Đoàn Thiên Thần</strong>
        <small>Giáo xứ Bắc Hòa</small>
      </div>
    </a>

    <nav class="site-nav" id="siteNav" role="navigation" aria-label="Điều hướng chính">
      <a href="/" class="nav-link <?= ($active_menu??'')==='home'?'active':'' ?>">
        <i data-lucide="home"></i> Trang chủ
      </a>
      <a href="/lich" class="nav-link <?= ($active_menu??'')==='schedule'?'active':'' ?>">
        <i data-lucide="calendar-days"></i> Lịch hát &amp; tập
      </a>
      <a href="/hop-thu" class="nav-link <?= ($active_menu??'')==='inbox'?'active':'' ?>">
        <i data-lucide="bell"></i> Thông báo
        <?php if (!empty($unread_count) && $unread_count > 0): ?>
          <span class="nav-badge" id="navUnreadBadge"><?= $unread_count ?></span>
        <?php endif; ?>
      </a>
      <?php if (!empty($session_user['user_id'])): ?>
        <a href="/chuyen-can" class="nav-link <?= ($active_menu??'')==='attendance'?'active':'' ?>">
          <i data-lucide="check-circle-2"></i> Chuyên cần
        </a>
      <?php endif; ?>
      <a href="/gia-nhap" class="nav-link <?= ($active_menu??'')==='apply'?'active':'' ?>">
        <i data-lucide="music-4"></i> Gia nhập
      </a>
    </nav>

    <div class="header-actions">
      <?php if (!empty($session_user['user_id'])): ?>
        <div class="client-user-wrap">
          <button type="button" class="header-user" id="clientUserBtn" aria-expanded="false">
            <div class="avatar"><?= mb_strtoupper(mb_substr($session_user['name'] ?: 'U', 0, 1)) ?></div>
            <span><?= htmlspecialchars($session_user['name'] ?? '') ?></span>
            <i data-lucide="chevron-down" class="chevron" style="width:14px;height:14px;color:rgba(255,255,255,.55)"></i>
          </button>
          <div class="client-dropdown" id="clientUserMenu">
            <div class="cd-header">
              <strong><?= htmlspecialchars($session_user['name'] ?? '') ?></strong>
              <small><?= htmlspecialchars($session_user['email'] ?? '') ?></small>
            </div>
            <?php if (!empty($session_user['is_admin'])): ?>
              <a href="/admin/dashboard" class="cd-item"><i data-lucide="shield"></i> Trang Quản trị</a>
              <div class="cd-divider"></div>
            <?php endif; ?>
            <a href="/chuyen-can" class="cd-item"><i data-lucide="check-circle-2"></i> Chuyên cần của tôi</a>
            <a href="/don-cua-toi" class="cd-item"><i data-lucide="clipboard-list"></i> Đơn gia nhập của tôi</a>
            <div class="cd-divider"></div>
            <a href="/logout" class="cd-item cd-danger"><i data-lucide="log-out"></i> Đăng xuất</a>
          </div>
        </div>
      <?php else: ?>
        <a href="/login"    class="btn btn-glass btn-sm">Đăng nhập</a>
        <a href="/register" class="btn btn-gold btn-sm hidden-mobile">Đăng ký</a>
      <?php endif; ?>
      <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu" aria-expanded="false">
        <i data-lucide="menu"></i>
      </button>
    </div>
  </div>
</header>

<!-- ── MAIN CONTENT ──────────────────────────────────────────── -->
<main class="site-main" id="mainContent">
  <?= $content ?>
</main>

<!-- ── FOOTER ───────────────────────────────────────────────── -->
<footer class="site-footer" role="contentinfo">
  <div class="footer-inner">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="logo-row">
          <img src="/assets/logo.png" alt="" onerror="this.style.display='none'"/>
          <div>
            <strong>Ca Đoàn Thiên Thần</strong>
            <small>Bổn mạng: Ba Tổng Lãnh Thiên Thần Gabriel, Michael, Raphael</small>
          </div>
        </div>
        <p>Phụng sự Thiên Chúa qua âm nhạc và lời ca thánh thiêng — Giáo xứ Bắc Hòa, Giáo hạt Phú Thịnh, Giáo phận Xuân Lộc.</p>
        <div class="footer-schedule">
          <div class="schedule-row"><i data-lucide="music"></i> Tập hát định kỳ: Thứ Bảy · 19:00</div>
          <div class="schedule-row"><i data-lucide="church"></i> Hát lễ Chúa Nhật: 05:00 &amp; 09:00</div>
          <div class="schedule-row"><i data-lucide="map-pin"></i> Thánh đường Giáo xứ Bắc Hòa, Xuân Lộc</div>
        </div>
      </div>

      <div class="footer-col">
        <h4>Điều hướng</h4>
        <a href="/"><i data-lucide="home"></i> Trang chủ</a>
        <a href="/lich"><i data-lucide="calendar-days"></i> Lịch ca đoàn</a>
        <a href="/hop-thu"><i data-lucide="bell"></i> Thông báo</a>
        <a href="/gia-nhap"><i data-lucide="user-plus"></i> Đăng ký gia nhập</a>
      </div>

      <div class="footer-col">
        <h4>Thành viên</h4>
        <?php if (!empty($session_user['user_id'])): ?>
          <a href="/chuyen-can"><i data-lucide="check-circle-2"></i> Chuyên cần cá nhân</a>
          <a href="/don-cua-toi"><i data-lucide="clipboard-list"></i> Đơn của tôi</a>
          <?php if (!empty($session_user['is_admin'])): ?>
            <a href="/admin/dashboard"><i data-lucide="shield"></i> Ban Điều Hành</a>
          <?php endif; ?>
          <a href="/logout"><i data-lucide="log-out"></i> Đăng xuất</a>
        <?php else: ?>
          <a href="/login"><i data-lucide="log-in"></i> Đăng nhập</a>
          <a href="/register"><i data-lucide="user-plus"></i> Tạo tài khoản</a>
          <a href="/verify-otp"><i data-lucide="mail-check"></i> Xác minh email</a>
        <?php endif; ?>
      </div>

      <div class="footer-col">
        <h4>Bốn Bè Hòa Ca</h4>
        <a href="/gia-nhap"><span class="badge badge-soprano">S</span> Soprano · Nữ cao</a>
        <a href="/gia-nhap"><span class="badge badge-alto">A</span> Alto · Nữ trầm</a>
        <a href="/gia-nhap"><span class="badge badge-tenor">T</span> Tenor · Nam cao</a>
        <a href="/gia-nhap"><span class="badge badge-bass">B</span> Bass · Nam trầm</a>
      </div>
    </div>

    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Ca Đoàn Thiên Thần <span class="cross-icon">✝</span> Giáo xứ Bắc Hòa</span>
      <span class="footer-motto">Laudate Dominum in chordis et organo</span>
    </div>
  </div>
</footer>

<script>
  lucide.createIcons();

  // Mobile nav toggle
  const mBtn = document.getElementById('mobileMenuBtn');
  const sNav = document.getElementById('siteNav');
  mBtn?.addEventListener('click', () => {
    const open = sNav.classList.toggle('open');
    mBtn.setAttribute('aria-expanded', open);
    mBtn.innerHTML = open ? '<i data-lucide="x"></i>' : '<i data-lucide="menu"></i>';
    lucide.createIcons();
  });

  // Client user dropdown
  const uBtn  = document.getElementById('clientUserBtn');
  const uMenu = document.getElementById('clientUserMenu');
  uBtn?.addEventListener('click', (e) => {
    e.stopPropagation();
    const open = uMenu.classList.toggle('open');
    uBtn.setAttribute('aria-expanded', open);
  });
  document.addEventListener('click', () => {
    uMenu?.classList.remove('open');
    uBtn?.setAttribute('aria-expanded', 'false');
  });

  // Scroll header elevation
  window.addEventListener('scroll', () => {
    document.getElementById('siteHeader')?.classList.toggle('scrolled', window.scrollY > 16);
  }, { passive: true });
</script>
</body>
</html>
