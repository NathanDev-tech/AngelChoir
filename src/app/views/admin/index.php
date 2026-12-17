<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title><?= htmlspecialchars($page_title ?? 'Admin') ?> — Ban Điều Hành Ca Đoàn</title>
  <link rel="icon" href="/assets/emblem.webp"/>
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
  <link rel="stylesheet" href="/assets/design-system.css?v=20261217"/>
  <link rel="stylesheet" href="/assets/admin-shell.css?v=20261217"/>
  <script src="/assets/search.js?v=20261216"></script>
  <link rel="stylesheet" href="/assets/admin.css?v=20261217"/>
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
