<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title><?= htmlspecialchars($page_title ?? 'Admin') ?> — Ban Điều Hành Ca Đoàn</title>
  <link rel="icon" href="/assets/emblem.webp"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet"/>
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
  <link rel="stylesheet" href="/assets/design-system.css?v=20261216"/>
  <style>
    /* ══════════════════════════════════════════════════════
       ADMIN SHELL — MODERN SACRED CHOIR
       ══════════════════════════════════════════════════════ */
    :root {
      --sidebar-w: 260px;
      --sidebar-collapsed: 74px;
      --topbar-h: 64px;
    }
    body { background: var(--ivory-100); }
    .admin-shell { display: flex; min-height: 100vh; }

    /* ── SIDEBAR ──────────────────────────────────────────── */
    .admin-sidebar {
      width: var(--sidebar-w);
      background: var(--navy-900);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0; left: 0;
      height: 100vh;
      z-index: 300;
      transition: width var(--dur) var(--ease), transform var(--dur) var(--ease);
      overflow: hidden;
      border-right: 1px solid rgba(198, 166, 106, .24);
    }
    .admin-sidebar.collapsed { width: var(--sidebar-collapsed); }
    .admin-sidebar.collapsed .sl-text,
    .admin-sidebar.collapsed .sl-badge,
    .admin-sidebar.collapsed .nav-section-label,
    .admin-sidebar.collapsed .brand-text,
    .admin-sidebar.collapsed .sf-info,
    .admin-sidebar.collapsed .sf-btn-danger { display: none; }
    .admin-sidebar.collapsed .sidebar-link { justify-content: center; padding: .7rem; margin: 2px .6rem; }
    .admin-sidebar.collapsed .sl-icon { margin: 0; }
    .admin-sidebar.collapsed .sidebar-brand { justify-content: center; padding: 1.15rem .75rem; }
    .admin-sidebar.collapsed .sidebar-brand img { width: 38px; height: 38px; }
    .admin-sidebar.collapsed .sf-user { justify-content: center; }
    .admin-sidebar.collapsed .sf-actions { flex-direction: column; align-items: center; }

    .sidebar-brand {
      display: flex;
      align-items: center;
      gap: .8rem;
      padding: 1.15rem 1.25rem;
      border-bottom: 1px solid rgba(255, 255, 255, .07);
      flex-shrink: 0;
      min-height: 72px;
      text-decoration: none;
    }
    .sidebar-brand img {
      width: 40px; height: 40px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid rgba(244, 190, 94, .45);
      flex-shrink: 0;
    }
    .brand-cross-fallback {
      width: 40px; height: 40px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--navy-800), var(--navy-900));
      display: none; align-items: center; justify-content: center;
      font-size: 1.15rem; color: var(--gold-400);
      border: 2px solid rgba(244, 190, 94, .45);
      flex-shrink: 0;
    }
    .brand-text strong {
      display: block;
      font-size: 1.05rem;
      font-weight: 700;
      color: #fff;
      font-family: 'Cormorant Garamond', Georgia, serif;
      line-height: 1.15;
      white-space: nowrap;
    }
    .brand-text span {
      display: block;
      font-size: .68rem;
      color: var(--gold-400);
      margin-top: 2px;
      font-weight: 600;
      letter-spacing: .04em;
      text-transform: uppercase;
      white-space: nowrap;
    }

    .sidebar-nav {
      flex: 1;
      overflow-y: auto;
      overflow-x: hidden;
      padding: .75rem 0;
      scrollbar-width: thin;
      scrollbar-color: rgba(255, 255, 255, .12) transparent;
    }
    .nav-section-label {
      font-size: .64rem;
      font-weight: 700;
      color: rgba(255, 255, 255, .34);
      text-transform: uppercase;
      letter-spacing: .1em;
      padding: 1rem 1.35rem .4rem;
      white-space: nowrap;
    }
    .sidebar-link {
      display: flex;
      align-items: center;
      gap: .75rem;
      padding: .6rem 1rem;
      margin: 2px .75rem;
      font-size: .84rem;
      font-weight: 500;
      color: rgba(255, 255, 255, .7);
      text-decoration: none;
      border-radius: var(--radius);
      transition: all var(--dur-fast) var(--ease);
      position: relative;
      white-space: nowrap;
    }
    .sidebar-link:hover { color: #fff; background: rgba(255, 255, 255, .08); }
    .sidebar-link.active {
      color: #fff;
      background: rgba(244, 190, 94, .14);
      font-weight: 600;
    }
    .sidebar-link.active::before {
      content: '';
      position: absolute;
      left: -.75rem; top: 6px; bottom: 6px;
      width: 3px;
      background: linear-gradient(180deg, var(--gold-400), var(--gold-600));
      border-radius: 0 3px 3px 0;
    }
    .sl-icon {
      width: 30px; height: 30px;
      display: flex; align-items: center; justify-content: center;
      border-radius: 8px;
      flex-shrink: 0;
      transition: background var(--dur-fast);
    }
    .sl-icon svg { width: 17px; height: 17px; }
    .sidebar-link.active .sl-icon { color: var(--gold-400); }
    .sl-text { flex: 1; }
    .sl-badge {
      background: #EF4444;
      color: #fff;
      font-size: .64rem;
      font-weight: 700;
      min-width: 20px;
      height: 20px;
      border-radius: var(--radius-full);
      display: flex; align-items: center; justify-content: center;
      padding: 0 .38rem;
    }

    .sidebar-footer {
      border-top: 1px solid rgba(255, 255, 255, .07);
      padding: 1rem 1.25rem;
      flex-shrink: 0;
      background: rgba(5, 9, 20, .3);
    }
    .sf-user {
      display: flex;
      align-items: center;
      gap: .75rem;
      margin-bottom: .75rem;
      overflow: hidden;
    }
    .sf-avatar {
      width: 34px; height: 34px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--gold-600), var(--gold-400));
      color: #fff;
      display: flex; align-items: center; justify-content: center;
      font-size: .78rem; font-weight: 800;
      flex-shrink: 0;
    }
    .sf-info strong {
      display: block;
      font-size: .82rem; font-weight: 600; color: rgba(255, 255, 255, .92);
      white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
      max-width: 155px;
    }
    .sf-info span { display: block; font-size: .68rem; color: rgba(255, 255, 255, .45); }
    .sf-actions { display: flex; gap: .45rem; }
    .sf-btn {
      width: 34px; height: 34px;
      display: flex; align-items: center; justify-content: center;
      border-radius: var(--radius);
      color: rgba(255, 255, 255, .62);
      background: rgba(255, 255, 255, .07);
      border: 1px solid rgba(255, 255, 255, .09);
      transition: all var(--dur-fast);
      text-decoration: none;
    }
    .sf-btn svg { width: 16px; height: 16px; }
    .sf-btn:hover { color: #fff; background: rgba(255, 255, 255, .14); }
    .sf-btn-danger:hover { background: rgba(239, 68, 68, .22); color: #FCA5A5; border-color: rgba(239, 68, 68, .35); }

    /* ── TOPBAR ──────────────────────────────────────────── */
    .admin-topbar {
      position: fixed;
      top: 0;
      left: var(--sidebar-w);
      right: 0;
      height: var(--topbar-h);
      background: rgba(255, 255, 255, .92);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--ivory-200);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 1.5rem;
      z-index: 200;
      transition: left var(--dur) var(--ease);
    }
    .admin-topbar.collapsed { left: var(--sidebar-collapsed); }

    .topbar-left { display: flex; align-items: center; gap: .875rem; min-width: 0; }
    .topbar-toggle {
      width: 36px; height: 36px;
      display: flex; align-items: center; justify-content: center;
      border-radius: var(--radius);
      border: 1.5px solid var(--slate-200);
      background: #fff;
      color: var(--slate-600);
      cursor: pointer;
      transition: all var(--dur-fast);
      flex-shrink: 0;
    }
    .topbar-toggle:hover { background: var(--ivory-50); color: var(--navy-900); border-color: var(--slate-300); }
    .topbar-toggle svg { width: 18px; height: 18px; }

    .topbar-breadcrumb { display: flex; align-items: center; gap: .4rem; min-width: 0; }
    .bc-item { font-size: .825rem; color: var(--slate-500); display: flex; align-items: center; gap: .3rem; text-decoration: none; white-space: nowrap; }
    .bc-item svg { width: 14px; height: 14px; }
    .bc-item:hover { color: var(--navy-800); }
    .bc-sep { color: var(--slate-300); display: flex; align-items: center; }
    .bc-sep svg { width: 14px; height: 14px; }
    .bc-current { font-weight: 700; color: var(--slate-900); overflow: hidden; text-overflow: ellipsis; }

    .topbar-right { display: flex; align-items: center; gap: .45rem; flex-shrink: 0; }
    .topbar-action {
      width: 36px; height: 36px;
      display: flex; align-items: center; justify-content: center;
      border-radius: var(--radius);
      color: var(--slate-500);
      text-decoration: none;
      transition: all var(--dur-fast);
    }
    .topbar-action svg { width: 18px; height: 18px; }
    .topbar-action:hover { background: var(--ivory-100); color: var(--navy-900); }
    .topbar-divider { width: 1px; height: 24px; background: var(--slate-200); margin: 0 .35rem; }

    .topbar-user {
      display: flex; align-items: center; gap: .6rem;
      padding: .32rem .75rem .32rem .35rem;
      border-radius: var(--radius-full);
      border: 1.5px solid var(--ivory-200);
      background: #fff;
      cursor: pointer;
      position: relative;
      transition: all var(--dur-fast);
    }
    .topbar-user:hover { border-color: var(--navy-800); background: var(--ivory-50); }
    .tu-avatar {
      width: 30px; height: 30px; border-radius: 50%;
      background: linear-gradient(135deg, var(--navy-900), var(--gold-600));
      color: #fff; font-size: .72rem; font-weight: 700;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }
    .tu-info strong { display: block; font-size: .8rem; font-weight: 600; color: var(--slate-800); line-height: 1.2; }
    .tu-info span   { display: block; font-size: .65rem; color: var(--slate-400); }

    .user-dropdown {
      position: absolute;
      top: calc(100% + 8px);
      right: 0;
      width: 230px;
      background: #fff;
      border: 1px solid var(--ivory-200);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-lg);
      z-index: 1000;
      overflow: hidden;
      opacity: 0; visibility: hidden; transform: translateY(-8px);
      transition: all var(--dur-fast) var(--ease);
    }
    .user-dropdown.open { opacity: 1; visibility: visible; transform: translateY(0); }
    .ud-header { padding: .875rem 1rem; border-bottom: 1px solid var(--slate-100); background: var(--ivory-50); }
    .ud-name  { font-size: .85rem; font-weight: 700; color: var(--slate-900); }
    .ud-email { font-size: .72rem; color: var(--slate-500); margin-top: 1px; overflow: hidden; text-overflow: ellipsis; }
    .ud-item {
      display: flex; align-items: center; gap: .625rem;
      padding: .65rem 1rem;
      font-size: .825rem; color: var(--slate-700); text-decoration: none;
      transition: background var(--dur-fast);
    }
    .ud-item svg { width: 15px; height: 15px; color: var(--slate-400); }
    .ud-item:hover { background: var(--ivory-50); color: var(--slate-900); }
    .ud-divider { height: 1px; background: var(--slate-100); margin: .25rem 0; }
    .ud-danger { color: var(--danger-600); }
    .ud-danger svg { color: var(--danger-600); }
    .ud-danger:hover { background: var(--danger-50); }

    /* ── MAIN CONTENT ─────────────────────────────────────── */
    .admin-main {
      flex: 1;
      margin-left: var(--sidebar-w);
      padding-top: var(--topbar-h);
      transition: margin-left var(--dur) var(--ease);
      min-width: 0;
    }
    .admin-main.collapsed { margin-left: var(--sidebar-collapsed); }

    .page-content {
      padding: 1.75rem 2rem 3rem;
      max-width: 1400px;
    }

    .page-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 1rem;
      margin-bottom: 1.65rem;
      flex-wrap: wrap;
    }
    .page-header-left h1 {
      font-family: 'Cormorant Garamond', Georgia, serif;
      font-size: 1.95rem;
      font-weight: 700;
      color: var(--navy-900);
      margin-bottom: .25rem;
      line-height: 1.15;
    }
    .page-header-left p { font-size: .84rem; color: var(--slate-500); }
    .page-header-actions { display: flex; gap: .6rem; flex-wrap: wrap; align-items: center; }

    /* Toast */
    #toast {
      position: fixed;
      bottom: 1.5rem;
      right: 1.5rem;
      z-index: 9999;
      display: flex;
      flex-direction: column;
      gap: .5rem;
      pointer-events: none;
    }
    .toast-item {
      display: flex;
      align-items: center;
      gap: .65rem;
      padding: .875rem 1.25rem;
      background: #fff;
      border: 1px solid var(--ivory-200);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-lg);
      font-size: .875rem;
      font-weight: 600;
      color: var(--slate-800);
      min-width: 260px;
      max-width: 380px;
      pointer-events: all;
      animation: toastIn .25s var(--ease);
    }
    .toast-item svg { width: 18px; height: 18px; flex-shrink: 0; }
    .toast-item.success { border-left: 4px solid #16A34A; }
    .toast-item.success svg { color: #16A34A; }
    .toast-item.error { border-left: 4px solid #DC2626; }
    .toast-item.error svg { color: #DC2626; }
    .toast-item.warning { border-left: 4px solid var(--gold-600); }
    .toast-item.warning svg { color: var(--gold-600); }
    @keyframes toastIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

    @media (max-width: 1024px) {
      .admin-sidebar { transform: translateX(-100%); }
      .admin-sidebar.mobile-open { transform: translateX(0); }
      .admin-main { margin-left: 0 !important; }
      .admin-topbar { left: 0 !important; }
      .page-content { padding: 1.25rem; }
    }
    @media (max-width: 640px) {
      .page-content { padding: 1rem; }
      .page-header { flex-direction: column; }
    }
    .admin-sidebar { background: linear-gradient(165deg, #5c1e2d, #38131d); height: 100dvh; }
    .sidebar-search input { font-size: 1rem; }
    .admin-sidebar .nav-section-label { color: #e2bfae; }
    .admin-sidebar .sidebar-link { color: #ffefe5; }
    .admin-sidebar .sidebar-link.active { color: #ffdda4; background: #ffffff18; }
    .admin-sidebar.collapsed .sidebar-search, .sidebar-link[hidden] { display: none; }
    .sidebar-search {
      display: flex; align-items: center; gap: .6rem; padding: .6rem .85rem;
      margin: 1rem .9rem 0; border: 1px solid #ffffff38; background: #ffffff0c;
      border-radius: var(--radius); color: #f1cf8d;
    }
    .sidebar-search svg { width: 16px; height: 16px; }
    .sidebar-search input { flex: 1; min-width: 0; background: none; color: white; border: 0; }
    .sidebar-search input::placeholder { color: #f1d9cf; }
    #navEmpty { color: #fff; padding: 1rem; font-size: .83rem; }
    .page-content, .admin-main { min-width: 0; }
    .topbar-breadcrumb { min-width: 0; }
    @media (max-width: 740px) {
      .admin-topbar .topbar-breadcrumb { display: none; }
      .admin-topbar { padding-inline: 1rem; }
    }
  </style>
  <script src="/assets/search.js?v=20261216"></script>
  <link rel="stylesheet" href="/assets/admin.css?v=20261216c"/>
</head>
<body>
<div class="admin-shell">

  <!-- Sidebar -->
  <?php include __DIR__ . '/partials/sidebar.php'; ?>

  <!-- Main -->
  <div class="admin-main" id="adminMain">

    <!-- Topbar -->
    <?php include __DIR__ . '/partials/navbar.php'; ?>

    <!-- Page Content -->
    <div class="page-content" id="pageContent">
      <?php if (!empty($schedule_error)): ?>
        <p class="alert alert-danger" role="alert">Chưa thể bổ sung lịch tự động. Vui lòng tải lại trang để thử lại.</p>
      <?php endif; ?>
      <?= $content ?>
    </div>

  </div>
</div>

<nav class="admin-dock" aria-label="Điều hướng nhanh">
  <?php foreach ([
    ['dashboard', '/admin/dashboard', 'layout-dashboard', 'Tổng quan'],
    ['members', '/admin/members', 'users', 'Ca viên'],
    ['events', '/admin/events', 'calendar-days', 'Lịch'],
    ['rollcall', '/admin/events?period=today&mode=attendance', 'list-checks', 'Điểm danh'],
    ['attendance', '/admin/attendance/stats', 'chart-column', 'Thống kê'],
  ] as [$key, $href, $glyph, $label]): ?>
    <a href="<?= $href ?>" <?= ($active_menu === $key || ($key === 'events' && $active_menu === 'week')) ? 'aria-current="page"' : '' ?>>
      <i data-lucide="<?= $glyph ?>"></i><?= $label ?>
    </a>
  <?php endforeach; ?>
</nav>
<div id="sidebarOverlay" style="display:none;position:fixed;inset:0;background:rgba(8,17,38,.55);z-index:290;backdrop-filter:blur(2px)"></div>
<div id="toast" role="status"></div>

<script>
window.lucide?.createIcons();

const sidebar  = document.getElementById('adminSidebar');
const main     = document.getElementById('adminMain');
const topbar   = document.querySelector('.admin-topbar');
const icon     = document.getElementById('toggleIcon');
const overlay  = document.getElementById('sidebarOverlay');
const isMobile = () => window.innerWidth <= 1024;

const navSearch = document.getElementById('navSearch');
const navLinks = sidebar.querySelectorAll('.sidebar-link');
for (const link of navLinks) {
  link.title = link.querySelector('.sl-text').textContent;
  link.setAttribute('aria-label', link.title);
}
function filterNavigation() {
  const term = searchKey(navSearch.value);
  let visible = 0;
  for (const link of navLinks) {
    link.hidden = !searchKey(link.title).includes(term);
    if (!link.hidden) visible++;
  }
  for (const label of sidebar.querySelectorAll('.nav-section-label')) label.hidden = !!term;
  document.getElementById('navEmpty').hidden = visible > 0;
}
navSearch.addEventListener('input', filterNavigation);
navSearch.addEventListener('keydown', e => {
  if (e.key === 'Enter') sidebar.querySelector('.sidebar-link:not([hidden])')?.click();
});
document.addEventListener('keydown', e => {
  if (e.key !== 'Escape') return;
  if (navSearch.value) {
    navSearch.value = '';
    filterNavigation();
  } else if (isMobile() && !collapsed) {
    collapsed = true;
    applySidebar();
    document.getElementById('sidebarToggle').focus();
  }
});

let collapsed = isMobile() ? true : (localStorage.getItem('sidebarCollapsed') === 'true');

function applySidebar() {
  sidebar.inert = isMobile() && collapsed;
  document.getElementById('sidebarToggle').setAttribute('aria-expanded', String(!collapsed));
  if (collapsed && navSearch.value) {
    navSearch.value = '';
    filterNavigation();
  }
  if (isMobile()) {
    sidebar.classList.remove('collapsed');
    sidebar.classList.toggle('mobile-open', !collapsed);
    overlay.style.display = !collapsed ? 'block' : 'none';
  } else {
    sidebar.classList.remove('mobile-open');
    overlay.style.display = 'none';
    sidebar.classList.toggle('collapsed', collapsed);
    main.classList.toggle('collapsed', collapsed);
    if (topbar) topbar.classList.toggle('collapsed', collapsed);
  }
  if (icon) {
    icon.setAttribute('data-lucide', collapsed ? 'panel-left-open' : 'panel-left-close');
    window.lucide?.createIcons();
  }
}

document.getElementById('sidebarToggle')?.addEventListener('click', () => {
  collapsed = !collapsed;
  if (!isMobile()) localStorage.setItem('sidebarCollapsed', collapsed);
  applySidebar();
  if (isMobile() && !collapsed) sidebar.querySelector('.sidebar-brand').focus();
});
overlay?.addEventListener('click', () => {
  collapsed = true;
  applySidebar();
});
window.matchMedia('(max-width: 1024px)').addEventListener('change', () => {
  if (isMobile()) {
    collapsed = true;
  } else {
    collapsed = localStorage.getItem('sidebarCollapsed') === 'true';
  }
  applySidebar();
});

applySidebar();

window.showToast = function(message, type = 'success') {
  const container = document.getElementById('toast');
  const item = document.createElement('div');
  item.className = 'toast-item ' + type;
  const iconName = type === 'success' ? 'check-circle-2' : (type === 'warning' ? 'alert-triangle' : 'alert-circle');
  item.innerHTML = `<i data-lucide="${iconName}"></i><span></span>`;
  item.querySelector('span').textContent = message;
  container.appendChild(item);
  window.lucide?.createIcons();
  setTimeout(() => {
    item.style.opacity = '0';
    item.style.transform = 'translateY(10px)';
    item.style.transition = 'all .3s';
    setTimeout(() => item.remove(), 300);
  }, 3200);
};

window.adminFetch = async function(url, options = {}) {
  try {
    const r = await fetch(url, {
      ...options,
      headers: { 'Content-Type': 'application/json', ...options.headers }
    });
    return await r.json();
  } catch (e) {
    return { success: false, message: 'Lỗi kết nối mạng.' };
  }
};
</script>
</body>
</html>
