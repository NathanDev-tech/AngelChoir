<header class="site-header">
  <div class="container">
    <a href="/" class="site-logo">
      <span class="logo-cross">✝</span>
      <div><strong>Ca Đoàn Thiên Thần</strong><small>Giáo xứ Bắc Hòa</small></div>
    </a>
    <nav class="site-nav" id="siteNav">
      <a href="/"         class="nav-link <?= $active_menu==='home'       ?'active':''?>">Trang chủ</a>
      <a href="/lich"     class="nav-link <?= $active_menu==='schedule'   ?'active':''?>">Lịch</a>
      <a href="/hop-thu"  class="nav-link <?= $active_menu==='inbox'      ?'active':''?>">
        Thông báo
        <?php if (!empty($unread_count) && $unread_count > 0): ?>
          <span class="badge-notify"><?= $unread_count ?></span>
        <?php endif; ?>
      </a>
      <?php if (!empty($session_user['user_id'])): ?>
        <a href="/chuyen-can" class="nav-link <?= $active_menu==='attendance'?'active':''?>">Chuyên cần</a>
      <?php endif; ?>
      <a href="/gia-nhap" class="nav-link <?= $active_menu==='apply'      ?'active':''?>">Tham gia</a>
    </nav>
    <div class="header-actions">
      <?php if (!empty($session_user['user_id'])): ?>
        <div class="user-menu">
          <span class="user-name"><?= htmlspecialchars($session_user['name']) ?></span>
          <a href="/logout" class="btn btn-sm btn-outline">Đăng xuất</a>
        </div>
      <?php else: ?>
        <a href="/login"    class="btn btn-sm btn-outline">Đăng nhập</a>
        <a href="/register" class="btn btn-sm btn-primary">Đăng ký</a>
      <?php endif; ?>
      <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu">☰</button>
    </div>
  </div>
</header>
<script>
document.getElementById('mobileMenuBtn')?.addEventListener('click',()=>{
  document.getElementById('siteNav')?.classList.toggle('open');
});
</script>
