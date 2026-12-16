<?php
$currentKind = $_GET['kind'] ?? '';
$isAllEvents = ($active_menu ?? '') === 'events' && $currentKind === '';
?>
<aside class="admin-sidebar" id="adminSidebar" role="navigation" aria-label="Điều hướng quản trị">

  <a href="/admin/dashboard" class="sidebar-brand">
    <img src="/assets/emblem.webp" alt="Ca Đoàn Thiên Thần"
         onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"/>
    <div class="brand-cross-fallback">✝</div>
    <div class="brand-text">
      <strong>Ca Đoàn Thiên Thần</strong>
      <span>Ban Điều Hành</span>
    </div>
  </a>

  <div class="sidebar-search">
    <i data-lucide="search"></i>
    <input type="search" id="navSearch" aria-label="Tìm mục quản trị" placeholder="Tìm mục quản trị"/>
  </div>
  <nav class="sidebar-nav">
    <p id="navEmpty" hidden role="status">Không có mục phù hợp.</p>

    <div class="nav-section-label">Tổng quan</div>
    <a href="/admin/dashboard" class="sidebar-link <?= ($active_menu??'')==='dashboard'?'active':'' ?>">
      <span class="sl-icon"><i data-lucide="layout-dashboard"></i></span>
      <span class="sl-text">Bảng điều hành</span>
    </a>

    <div class="nav-section-label">Quản lý Ca đoàn</div>
    <a href="/admin/members" class="sidebar-link <?= ($active_menu??'')==='members'?'active':'' ?>">
      <span class="sl-icon"><i data-lucide="users"></i></span>
      <span class="sl-text">Ca viên &amp; Phân bè</span>
    </a>
    <a href="/admin/applications?status=pending" class="sidebar-link <?= ($active_menu??'')==='applications'?'active':'' ?>">
      <span class="sl-icon"><i data-lucide="clipboard-list"></i></span>
      <span class="sl-text">Đơn gia nhập</span>
      <?php if (!empty($pending_apps_count ?? 0)): ?>
        <span class="sl-badge"><?= (int)$pending_apps_count ?></span>
      <?php endif; ?>
    </a>

    <div class="nav-section-label">Phụng vụ &amp; Lịch</div>
    <a href="/admin/events" class="sidebar-link <?= $isAllEvents?'active':'' ?>">
      <span class="sl-icon"><i data-lucide="calendar-days"></i></span>
      <span class="sl-text">Tất cả lịch</span>
    </a>
    <a href="/admin/events?kind=rehearsal" class="sidebar-link <?= (($active_menu??'')==='events'&&$currentKind==='rehearsal')?'active':'' ?>">
      <span class="sl-icon"><i data-lucide="music"></i></span>
      <span class="sl-text">Lịch tập hát</span>
    </a>
    <a href="/admin/events?kind=liturgy" class="sidebar-link <?= (($active_menu??'')==='events'&&$currentKind==='liturgy')?'active':'' ?>">
      <span class="sl-icon"><i data-lucide="church"></i></span>
      <span class="sl-text">Lịch phụng vụ</span>
    </a>
    <a href="/admin/events/week" class="sidebar-link <?= ($active_menu??'')==='week'?'active':'' ?>">
      <span class="sl-icon"><i data-lucide="calendar-plus"></i></span>
      <span class="sl-text">Lập lịch tuần</span>
    </a>
    <a href="/admin/events?period=today&mode=attendance" class="sidebar-link <?= ($active_menu??'')==='rollcall'?'active':'' ?>">
      <span class="sl-icon"><i data-lucide="list-checks"></i></span>
      <span class="sl-text">Điểm danh</span>
    </a>
    <a href="/admin/attendance/stats" class="sidebar-link <?= ($active_menu??'')==='attendance'?'active':'' ?>">
      <span class="sl-icon"><i data-lucide="check-circle-2"></i></span>
      <span class="sl-text">Thống kê chuyên cần</span>
    </a>

    <div class="nav-section-label">Truyền thông</div>
    <a href="/admin/announcements" class="sidebar-link <?= ($active_menu??'')==='announcements'?'active':'' ?>">
      <span class="sl-icon"><i data-lucide="bell"></i></span>
      <span class="sl-text">Thông báo</span>
    </a>

  </nav>

  <div class="sidebar-footer">
    <div class="sf-user">
      <div class="sf-avatar"><?= mb_strtoupper(mb_substr($session_user['name'] ?: 'A', 0, 1)) ?></div>
      <div class="sf-info">
        <strong><?= htmlspecialchars(mb_substr($session_user['name'] ?? '', 0, 22)) ?></strong>
        <span>Ban Điều Hành</span>
      </div>
    </div>
    <div class="sf-actions">
      <a href="/"              class="sf-btn" title="Xem trang ca đoàn"><i data-lucide="globe"></i></a>
      <a href="/admin/profile" class="sf-btn" title="Hồ sơ"><i data-lucide="user-circle"></i></a>
      <a href="/admin/logout"  class="sf-btn sf-btn-danger" title="Đăng xuất"><i data-lucide="log-out"></i></a>
    </div>
  </div>

</aside>
