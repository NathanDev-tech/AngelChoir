<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <meta name="description" content="Ca Đoàn Thiên Thần — Giáo xứ Bắc Hòa, Giáo hạt Phú Thịnh, Giáo phận Xuân Lộc"/>
  <title><?= ($active_menu ?? '') === 'home' ? 'Ca Đoàn Thiên Thần · Giáo xứ Bắc Hòa' : htmlspecialchars($page_title ?? '') . ' — Ca Đoàn Thiên Thần' ?></title>

  <link rel="icon" href="/assets/emblem.webp"/>
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
  <link rel="stylesheet" href="/assets/design-system.css?v=20261217"/>

  <link rel="stylesheet" href="/assets/site.css?v=20261217"/>
  <?php if (in_array($active_menu ?? '', ['home', 'schedule', 'about'], true)): ?>
    <link rel="stylesheet" href="/assets/<?= $active_menu ?>.css?v=20261217b"/>
  <?php endif; ?>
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
      <a href="/gioi-thieu" class="nav-link <?= ($active_menu??'')==='about'?'active':'' ?>">Giới thiệu</a>
      <a href="/gioi-thieu#bon-be" class="nav-link">Bốn bè hát</a>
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
    <a href="/gioi-thieu" class="nav-link <?= ($active_menu??'')==='about'?'active':'' ?>" onclick="closeMobileDrawer()"><i data-lucide="book-open"></i> Giới thiệu</a>
    <a href="/gioi-thieu#bon-be" class="nav-link" onclick="closeMobileDrawer()"><i data-lucide="music"></i> Bốn bè hát</a>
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

<?php if (($active_menu ?? '') !== 'home'): ?>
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
        <a href="/gioi-thieu"><i data-lucide="book-open"></i> Giới thiệu ca đoàn</a>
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
        <a href="/gioi-thieu#bon-be">Soprano · Nữ cao</a>
        <a href="/gioi-thieu#bon-be">Alto · Nữ trầm</a>
        <a href="/gioi-thieu#bon-be">Tenor · Nam cao</a>
        <a href="/gioi-thieu#bon-be">Bass · Nam trầm</a>
      </div>
    </div>

    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Ca Đoàn Thiên Thần · Giáo xứ Bắc Hòa, Xuân Lộc, Đồng Nai</span>
      <span class="footer-motto">Laudate Dominum in chordis et organo</span>
    </div>
  </div>
</footer>
<?php endif; ?>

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

  window.matchMedia('(max-width: 1179px)').addEventListener('change', closeMobileDrawer);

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
