<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <meta name="description" content="Ca Đoàn Thiên Thần — Giáo xứ Bắc Hòa, Giáo hạt Phú Thịnh, Giáo phận Xuân Lộc"/>
  <title><?= ($active_menu ?? '') === 'home' ? 'Ca Đoàn Thiên Thần · Giáo xứ Bắc Hòa' : htmlspecialchars($page_title ?? '') . ' — Ca Đoàn Thiên Thần' ?></title>

  <link rel="icon" href="/assets/emblem.webp"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet"/>
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
  <link rel="stylesheet" href="/assets/design-system.css?v=20261216"/>

  <style>
    /* ── HEADER ───────────────────────────────────────────────── */
    .site-header {
      position: sticky;
      top: 0;
      z-index: 250;
      background: rgba(255, 252, 246, .97);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(198, 166, 106, .28);
      transition: box-shadow var(--dur) var(--ease);
    }
    .site-header.scrolled { box-shadow: 0 5px 22px rgba(62, 30, 18, .09); }
    .site-header .inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      height: 76px;
      max-width: 1260px;
      margin: 0 auto;
      padding: 0 1.5rem;
    }
    .site-logo {
      display: flex;
      align-items: center;
      gap: .7rem;
      flex-shrink: 0;
      min-width: 0;
    }
    .site-logo img, .site-logo .logo-fallback {
      width: 46px; height: 46px;
      border-radius: 50%;
      object-fit: cover;
      border: 1.5px solid rgba(198, 166, 106, .65);
      flex-shrink: 0;
      background: #fff;
    }
    .site-logo .logo-fallback {
      display: none;
      background: var(--navy-800);
      align-items: center; justify-content: center;
      color: var(--gold-500); font-size: 1.1rem;
    }
    .site-logo-text { min-width: 0; }
    .site-logo-text strong {
      display: block;
      font-family: 'Cormorant Garamond', Georgia, serif;
      font-size: 1.32rem;
      font-weight: 700;
      color: var(--navy-900);
      line-height: 1.1;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .site-logo-text small {
      display: block;
      font-size: .7rem;
      color: var(--gold-700);
      font-weight: 500;
      margin-top: 2px;
      white-space: nowrap;
    }

    /* Desktop Nav */
    .site-nav {
      display: flex;
      align-items: center;
      gap: .15rem;
      justify-content: center;
    }
    .nav-link {
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      padding: .48rem .85rem;
      border-radius: var(--radius-full);
      font-size: .83rem;
      font-weight: 500;
      color: rgba(255, 255, 255, .78);
      transition: all var(--dur-fast) var(--ease);
      position: relative;
      white-space: nowrap;
    }
    .nav-link svg { width: 15px; height: 15px; }
    .site-nav .nav-link { color: var(--text-dark); }
    .site-nav .nav-link:hover, .site-nav .nav-link.active { color: var(--navy-800); }
    .site-nav .nav-link.active::after {
      content: ""; position: absolute; inset: auto .85rem -.25rem;
      height: 2px; background: var(--gold-600);
    }
    .mobile-drawer .nav-link:is(:hover, .active) { background: #ffffff19; color: var(--gold-400); }
    .site-header .btn { border-radius: 99px; padding: .75rem 1.15rem; }
    .site-header :is(.mobile-menu-btn, .header-user) {
      color: var(--navy-900); background: var(--ivory-50); border-color: var(--ivory-200);
    }
    .site-header .header-user .chevron { color: inherit !important; }
    .nav-badge {
      background: #B83232;
      color: #fff;
      font-size: .64rem;
      font-weight: 700;
      padding: .15rem .42rem;
      border-radius: var(--radius-full);
      line-height: 1;
      min-width: 17px;
      text-align: center;
    }

    /* Header Actions */
    .header-actions { display: flex; align-items: center; gap: .55rem; flex-shrink: 0; }
    .desktop-auth-group { display: flex; align-items: center; gap: .5rem; }
    .client-user-wrap { position: relative; }
    .header-user {
      display: flex; align-items: center; gap: .5rem;
      padding: .32rem .75rem .32rem .35rem;
      border-radius: var(--radius-full);
      background: rgba(255, 255, 255, .08);
      border: 1px solid rgba(198, 166, 106, .35);
      color: #fff;
      cursor: pointer;
    }
    .header-user .avatar {
      width: 28px; height: 28px; border-radius: 50%;
      background: var(--gold-500); color: var(--navy-900);
      display: flex; align-items: center; justify-content: center;
      font-size: .72rem; font-weight: 700;
    }
    .header-user span { font-size: .8rem; font-weight: 600; max-width: 110px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

    .client-dropdown {
      position: absolute; top: calc(100% + 10px); right: 0; width: 230px;
      background: #fff; border: 1px solid var(--ivory-200);
      border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);
      z-index: 300; overflow: hidden;
      opacity: 0; visibility: hidden; transform: translateY(-6px);
      transition: all var(--dur-fast) var(--ease);
    }
    .client-dropdown.open { opacity: 1; visibility: visible; transform: translateY(0); }
    .cd-header { padding: .85rem 1rem; background: var(--ivory-50); border-bottom: 1px solid var(--ivory-200); }
    .cd-header strong { display: block; font-size: .85rem; color: var(--navy-900); }
    .cd-header small { display: block; font-size: .72rem; color: var(--text-muted); overflow: hidden; text-overflow: ellipsis; }
    .cd-item { display: flex; align-items: center; gap: .6rem; padding: .65rem 1rem; font-size: .84rem; font-weight: 500; color: var(--text-dark); }
    .cd-item svg { width: 15px; height: 15px; color: var(--text-soft); }
    .cd-item:hover { background: var(--ivory-50); color: var(--navy-900); }
    .cd-divider { height: 1px; background: var(--ivory-200); }
    .cd-danger { color: var(--danger-700); }
    .cd-danger svg { color: var(--danger-700); }

    /* Mobile Drawer & Toggle */
    .mobile-menu-btn {
      display: none;
      align-items: center; justify-content: center;
      width: 40px; height: 40px;
      border-radius: var(--radius);
      background: rgba(255, 255, 255, .1);
      border: 1px solid rgba(198, 166, 106, .35);
      color: #fff;
      flex-shrink: 0;
    }
    .mobile-menu-btn svg { width: 20px; height: 20px; }

    .mobile-drawer {
      display: none;
      position: fixed;
      top: 76px; left: 0; right: 0;
      background: var(--navy-900);
      border-bottom: 1px solid rgba(198, 166, 106, .3);
      padding: 1rem 1.25rem 1.5rem;
      z-index: 240;
      box-shadow: var(--shadow-lg);
      max-height: calc(100vh - 76px);
      overflow-y: auto;
    }
    .mobile-drawer.open { display: block; }
    .mobile-drawer .nav-link {
      width: 100%;
      padding: .78rem 1rem;
      border-radius: var(--radius);
      font-size: .92rem;
    }
    .mobile-drawer-actions {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: .6rem;
      margin-top: .9rem;
      padding-top: .9rem;
      border-top: 1px solid rgba(255, 255, 255, .12);
    }

    .site-main { min-height: calc(100vh - 76px - 320px); }

    /* ── FOOTER ───────────────────────────────────────────────── */
    .site-footer {
      background: var(--navy-900);
      color: rgba(255, 255, 255, .74);
      border-top: 2px solid var(--gold-500);
      padding: 3.5rem 0 0;
      margin-top: 4.5rem;
    }
    .footer-inner { max-width: 1180px; margin: 0 auto; padding: 0 1.5rem; }
    .footer-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 2.25rem;
      padding-bottom: 2.75rem;
      border-bottom: 1px solid rgba(255, 255, 255, .1);
    }
    .footer-brand .logo-row { display: flex; align-items: center; gap: .8rem; margin-bottom: .9rem; }
    .footer-brand .logo-row img { width: 46px; height: 46px; border-radius: 50%; border: 1.5px solid var(--gold-500); background: #fff; object-fit: cover; }
    .footer-brand .logo-row strong {
      display: block; color: #fff; font-size: 1.15rem; font-weight: 700;
      font-family: 'Cormorant Garamond', Georgia, serif; line-height: 1.15;
    }
    .footer-brand .logo-row small { display: block; font-size: .74rem; color: var(--gold-400); margin-top: 2px; }
    .footer-brand p { font-size: .84rem; line-height: 1.7; color: rgba(255, 255, 255, .72); max-width: 320px; }
    .footer-schedule {
      margin-top: 1.15rem; padding: .9rem 1rem;
      background: rgba(255, 255, 255, .05);
      border: 1px solid rgba(198, 166, 106, .22);
      border-radius: var(--radius); font-size: .8rem;
    }
    .footer-schedule .schedule-row { display: flex; align-items: center; gap: .55rem; color: rgba(255, 255, 255, .86); padding: .24rem 0; }
    .footer-schedule .schedule-row svg { width: 14px; height: 14px; color: var(--gold-500); flex-shrink: 0; }
    .footer-col h4 {
      font-size: .74rem; font-weight: 700; color: var(--gold-400);
      text-transform: uppercase; letter-spacing: .09em; margin-bottom: .95rem;
    }
    .footer-col a {
      display: flex; align-items: center; gap: .45rem;
      font-size: .84rem; color: rgba(255, 255, 255, .72); padding: .34rem 0;
      transition: color var(--dur-fast);
    }
    .footer-col a:hover { color: #fff; }
    .footer-col a svg { width: 14px; height: 14px; color: rgba(198, 166, 106, .7); }
    .footer-bottom {
      display: flex; align-items: center; justify-content: space-between;
      padding: 1.25rem 0; font-size: .8rem; color: rgba(255, 255, 255, .6);
      flex-wrap: wrap; gap: .5rem;
    }
    .footer-motto { font-family: 'Cormorant Garamond', Georgia, serif; font-style: italic; font-size: .95rem; color: var(--gold-400); }

    @media (max-width: 1130px) {
      .site-nav { display: none; }
      .desktop-auth-group .btn-ghost { display: none; }
      .desktop-auth-group .btn-primary { padding: .65rem .85rem; }
      .mobile-menu-btn { display: flex; }
      .header-user span, .header-user .chevron { display: none; }
      .site-logo { flex-shrink: 1; }
      .header-user { padding: .28rem; }
      .footer-grid { grid-template-columns: 1fr 1fr; gap: 2rem; }
      .footer-brand { grid-column: 1 / -1; }
    }
    @media (max-width: 380px) {
      .desktop-auth-group { display: none; }
    }
    @media (max-width: 640px) {
      .site-header .inner { padding: 0 1rem; gap: .6rem; }
      .site-logo-text strong { font-size: 1rem; }
      .desktop-auth-group svg { display: none; }
      .footer-grid { grid-template-columns: 1fr; gap: 1.6rem; }
      .footer-inner { padding: 0 1rem; }
      .footer-bottom { flex-direction: column; text-align: center; }
      .site-footer { margin-top: 3rem; }
    }
  </style>
  <script src="/assets/search.js?v=20261216"></script>
</head>
<body>
<a class="skip-link" href="#mainContent">Đến nội dung chính</a>

<header class="site-header" id="siteHeader">
  <div class="inner">
    <a href="/" class="site-logo" aria-label="Ca Đoàn Thiên Thần">
      <img src="/assets/emblem.webp" alt="Logo Ca Đoàn Thiên Thần" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"/>
      <div class="logo-fallback">✝</div>
      <div class="site-logo-text">
        <strong>Ca Đoàn Thiên Thần</strong>
        <small>Giáo xứ Bắc Hòa</small>
      </div>
    </a>

    <nav class="site-nav" aria-label="Điều hướng chính">
      <a href="/" class="nav-link <?= ($active_menu??'')==='home'?'active':'' ?>">Trang chủ</a>
      <a href="/#gioi-thieu" class="nav-link">Giới thiệu</a>
      <a href="/#bon-be" class="nav-link">Bốn bè hát</a>
      <a href="/lich" class="nav-link <?= ($active_menu??'')==='schedule'?'active':'' ?>">Lịch sinh hoạt</a>
      <a href="/hop-thu" class="nav-link <?= ($active_menu??'')==='inbox'?'active':'' ?>">
        Thông báo
        <?php if (!empty($unread_count) && $unread_count > 0): ?>
          <span class="nav-badge" id="navUnreadBadge"><?= $unread_count ?></span>
        <?php endif; ?>
      </a>
      <?php if (!empty($session_user['user_id'])): ?>
        <a href="/chuyen-can" class="nav-link <?= ($active_menu??'')==='attendance'?'active':'' ?>">Chuyên cần</a>
      <?php endif; ?>
    </nav>

    <div class="header-actions">
      <?php if (!empty($session_user['user_id'])): ?>
        <div class="client-user-wrap">
          <button type="button" class="header-user" id="clientUserBtn" aria-expanded="false" aria-label="Tài khoản">
            <div class="avatar"><?= mb_strtoupper(mb_substr($session_user['name'] ?: 'U', 0, 1)) ?></div>
            <span><?= htmlspecialchars($session_user['name'] ?? '') ?></span>
            <i data-lucide="chevron-down" class="chevron" style="width:14px;height:14px;color:rgba(255,255,255,.65)"></i>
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
        <div class="desktop-auth-group">
          <a href="/login" class="btn btn-ghost btn-sm">Đăng nhập</a>
          <a href="/gia-nhap" class="btn btn-primary btn-sm">Gia nhập <i data-lucide="arrow-up-right"></i></a>
        </div>
      <?php endif; ?>
      <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Mở menu điều hướng" aria-expanded="false" aria-controls="mobileDrawer">
        <i data-lucide="menu"></i>
      </button>
    </div>
  </div>
</header>

<!-- Mobile Navigation Drawer -->
<div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
  <nav class="flex flex-col gap-1" aria-label="Menu di động">
    <a href="/" class="nav-link <?= ($active_menu??'')==='home'?'active':'' ?>"><i data-lucide="home"></i> Trang chủ</a>
    <a href="/#gioi-thieu" class="nav-link" onclick="closeMobileDrawer()"><i data-lucide="book-open"></i> Giới thiệu</a>
    <a href="/#bon-be" class="nav-link" onclick="closeMobileDrawer()"><i data-lucide="music"></i> Bốn bè hát</a>
    <a href="/lich" class="nav-link <?= ($active_menu??'')==='schedule'?'active':'' ?>"><i data-lucide="calendar-days"></i> Lịch sinh hoạt</a>
    <a href="/hop-thu" class="nav-link <?= ($active_menu??'')==='inbox'?'active':'' ?>">
      <i data-lucide="bell"></i> Thông báo
      <?php if (!empty($unread_count) && $unread_count > 0): ?>
        <span class="nav-badge"><?= $unread_count ?></span>
      <?php endif; ?>
    </a>
    <?php if (!empty($session_user['user_id'])): ?>
      <a href="/chuyen-can" class="nav-link <?= ($active_menu??'')==='attendance'?'active':'' ?>"><i data-lucide="check-circle-2"></i> Chuyên cần</a>
      <a href="/don-cua-toi" class="nav-link"><i data-lucide="clipboard-list"></i> Đơn của tôi</a>
    <?php endif; ?>
    <a href="/gia-nhap" class="nav-link <?= ($active_menu??'')==='apply'?'active':'' ?>"><i data-lucide="music-4"></i> Đăng ký gia nhập</a>
  </nav>

  <?php if (empty($session_user['user_id'])): ?>
    <div class="mobile-drawer-actions">
      <a href="/login" class="btn btn-glass btn-sm w-full">Đăng nhập</a>
      <a href="/register" class="btn btn-gold btn-sm w-full">Tạo tài khoản</a>
    </div>
  <?php else: ?>
    <div class="mobile-drawer-actions" style="grid-template-columns:1fr">
      <a href="/logout" class="btn btn-glass btn-sm w-full"><i data-lucide="log-out"></i> Đăng xuất (<?= htmlspecialchars($session_user['name'] ?? '') ?>)</a>
    </div>
  <?php endif; ?>
</div>

<main class="site-main" id="mainContent">
  <?= $content ?>
</main>

<footer class="site-footer" role="contentinfo">
  <div class="footer-inner">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="logo-row">
          <img src="/assets/emblem.webp" alt="Logo Ca Đoàn Thiên Thần" onerror="this.style.display='none'"/>
          <div>
            <strong>Ca Đoàn Thiên Thần</strong>
            <small>Giáo xứ Bắc Hòa · Giáo hạt Phú Thịnh · Giáo phận Xuân Lộc</small>
          </div>
        </div>
        <p>Phụng sự Thiên Chúa qua âm nhạc và thánh ca phụng vụ, hiệp thông xây dựng cộng đoàn đức tin tại Giáo xứ Bắc Hòa.</p>
        <div class="footer-schedule">
          <div class="schedule-row"><i data-lucide="music"></i> Tập hát vào <?= WeeklySchedule::summary('rehearsal') ?></div>
          <div class="schedule-row"><i data-lucide="church"></i> Hát lễ từ <?= WeeklySchedule::summary('liturgy') ?></div>
          <div class="schedule-row"><i data-lucide="map-pin"></i> Nhà thờ Bắc Hòa, Xuân Lộc, Đồng Nai</div>
        </div>
      </div>

      <div class="footer-col">
        <h4>Liên kết nhanh</h4>
        <a href="/"><i data-lucide="home"></i> Trang chủ</a>
        <a href="/#gioi-thieu"><i data-lucide="book-open"></i> Giới thiệu ca đoàn</a>
        <a href="/lich"><i data-lucide="calendar-days"></i> Lịch sinh hoạt</a>
        <a href="/hop-thu"><i data-lucide="bell"></i> Thông báo</a>
        <a href="/gia-nhap"><i data-lucide="user-plus"></i> Đăng ký gia nhập</a>
      </div>

      <div class="footer-col">
        <h4>Thành viên</h4>
        <?php if (!empty($session_user['user_id'])): ?>
          <a href="/chuyen-can"><i data-lucide="check-circle-2"></i> Chuyên cần cá nhân</a>
          <a href="/don-cua-toi"><i data-lucide="clipboard-list"></i> Đơn của tôi</a>
          <?php if (!empty($session_user['is_admin'])): ?>
            <a href="/admin/dashboard"><i data-lucide="shield"></i> Trang Quản trị</a>
          <?php endif; ?>
          <a href="/logout"><i data-lucide="log-out"></i> Đăng xuất</a>
        <?php else: ?>
          <a href="/login"><i data-lucide="log-in"></i> Đăng nhập</a>
          <a href="/register"><i data-lucide="user-plus"></i> Đăng ký tài khoản</a>
          <a href="/verify-otp"><i data-lucide="mail-check"></i> Xác minh email OTP</a>
        <?php endif; ?>
      </div>

      <div class="footer-col">
        <h4>Bốn bè hát</h4>
        <a href="/#bon-be">Soprano · Nữ cao</a>
        <a href="/#bon-be">Alto · Nữ trầm</a>
        <a href="/#bon-be">Tenor · Nam cao</a>
        <a href="/#bon-be">Bass · Nam trầm</a>
      </div>
    </div>

    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Ca Đoàn Thiên Thần · Giáo xứ Bắc Hòa, Xuân Lộc, Đồng Nai</span>
      <span class="footer-motto">Laudate Dominum in chordis et organo</span>
    </div>
  </div>
</footer>

<script>
  window.lucide?.createIcons();

  const mBtn = document.getElementById('mobileMenuBtn');
  const mDrawer = document.getElementById('mobileDrawer');

  function closeMobileDrawer() {
    if (!mDrawer || !mBtn) return;
    mDrawer.classList.remove('open');
    mDrawer.setAttribute('aria-hidden', 'true');
    mBtn.setAttribute('aria-expanded', 'false');
    mBtn.innerHTML = '<i data-lucide="menu"></i>';
    window.lucide?.createIcons();
  }

  mBtn?.addEventListener('click', (e) => {
    e.stopPropagation();
    closeUserMenu();
    const isOpen = mDrawer.classList.toggle('open');
    mDrawer.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
    mBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    mBtn.innerHTML = isOpen ? '<i data-lucide="x"></i>' : '<i data-lucide="menu"></i>';
    window.lucide?.createIcons();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    if (mDrawer.classList.contains('open')) {
      closeMobileDrawer();
      mBtn.focus();
    }
    if (uMenu?.classList.contains('open')) {
      closeUserMenu();
      uBtn.focus();
    }
  });

  window.matchMedia('(max-width: 1130px)').addEventListener('change', closeMobileDrawer);

  // Client user dropdown
  const uBtn = document.getElementById('clientUserBtn');
  const uMenu = document.getElementById('clientUserMenu');
  uBtn?.addEventListener('click', (e) => {
    e.stopPropagation();
    closeMobileDrawer();
    const open = uMenu.classList.toggle('open');
    uBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
  document.addEventListener('click', (e) => {
    if (!uMenu?.contains(e.target)) closeUserMenu();
    if (mDrawer.classList.contains('open') && !mDrawer.contains(e.target)) closeMobileDrawer();
  });
  function closeUserMenu() {
    uMenu?.classList.remove('open');
    uBtn?.setAttribute('aria-expanded', 'false');
  }

  window.addEventListener('scroll', () => {
    document.getElementById('siteHeader')?.classList.toggle('scrolled', window.scrollY > 12);
  }, { passive: true });
</script>
</body>
</html>
