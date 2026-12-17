<header class="admin-topbar" role="banner">
  <div class="topbar-left">
    <button type="button" class="topbar-toggle" id="sidebarToggle" aria-controls="adminSidebar" aria-label="Thu gọn/mở rộng thanh bên">
      <i data-lucide="panel-left-close" id="toggleIcon"></i>
    </button>
    <nav class="topbar-breadcrumb" aria-label="Breadcrumb">
      <a href="/admin/dashboard" class="bc-item" aria-label="Bảng điều hành"><i data-lucide="home"></i></a>
      <span class="bc-sep"><i data-lucide="chevron-right"></i></span>
      <span class="bc-item bc-current"><?= htmlspecialchars($page_title ?? 'Bảng điều hành') ?></span>
    </nav>
  </div>
  <div class="topbar-right">
    <a href="/admin/members/add"       class="topbar-action" data-tip="Thêm ca viên" aria-label="Thêm ca viên"><i data-lucide="user-plus"></i></a>
    <a href="/admin/events/add"        class="topbar-action" data-tip="Thêm lịch" aria-label="Thêm lịch"><i data-lucide="calendar-plus"></i></a>
    <a href="/admin/announcements/add" class="topbar-action" data-tip="Soạn thông báo" aria-label="Soạn thông báo"><i data-lucide="bell-plus"></i></a>
    <a href="/"                        class="topbar-action hidden-mobile" data-tip="Trang ca đoàn" aria-label="Trang ca đoàn"><i data-lucide="external-link"></i></a>
    <div class="topbar-divider"></div>

    <div class="topbar-user" id="userMenuTrigger" role="button" tabindex="0" aria-label="Tài khoản quản trị" aria-expanded="false" aria-controls="userDropdown">
      <div class="tu-avatar"><?= mb_strtoupper(mb_substr($session_user['name'] ?: 'A', 0, 1)) ?></div>
      <div class="tu-info hidden-mobile">
        <strong><?= htmlspecialchars(mb_substr($session_user['name'] ?? '', 0, 18)) ?></strong>
        <span>Ban Điều Hành</span>
      </div>
      <i data-lucide="chevron-down" style="width:14px;height:14px;color:var(--slate-400)" class="hidden-mobile"></i>

      <div class="user-dropdown" id="userDropdown">
        <div class="ud-header">
          <div class="ud-name"><?= htmlspecialchars($session_user['name'] ?? '') ?></div>
          <div class="ud-email"><?= htmlspecialchars($session_user['email'] ?? '') ?></div>
        </div>
        <a href="/admin/profile" class="ud-item"><i data-lucide="user-circle"></i> Hồ sơ của tôi</a>
        <a href="/"              class="ud-item"><i data-lucide="globe"></i> Xem trang ca đoàn</a>
        <div class="ud-divider"></div>
        <a href="/admin/logout"  class="ud-item ud-danger"><i data-lucide="log-out"></i> Đăng xuất</a>
      </div>
    </div>
  </div>
</header>
<script>
(function(){
  const trigger = document.getElementById('userMenuTrigger');
  const dropdown = document.getElementById('userDropdown');
  if (trigger && dropdown) {
    function toggleUserMenu(open) {
      dropdown.classList.toggle('open', open);
      trigger.setAttribute('aria-expanded', String(open));
    }
    trigger.addEventListener('click', e => {
      e.stopPropagation();
      toggleUserMenu(!dropdown.classList.contains('open'));
    });
    trigger.addEventListener('keydown', e => {
      if (e.key === 'Escape') {
        toggleUserMenu(false);
        trigger.focus();
      } else if (e.target === trigger && ['Enter', ' '].includes(e.key)) {
        e.preventDefault();
        trigger.click();
      }
    });
    trigger.addEventListener('focusout', e => {
      if (!trigger.contains(e.relatedTarget)) toggleUserMenu(false);
    });
    document.addEventListener('click', () => toggleUserMenu(false));
  }
})();
</script>
