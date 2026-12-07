<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand"><span class="logo-cross">✝</span><strong>Ca Đoàn Thiên Thần</strong></div>
        <p>Giáo xứ Bắc Hòa · Giáo hạt Phú Thịnh</p>
        <p>Giáo phận Xuân Lộc</p>
      </div>
      <div>
        <h4>Liên kết</h4>
        <a href="/">Trang chủ</a>
        <a href="/lich">Lịch ca đoàn</a>
        <a href="/hop-thu">Thông báo</a>
        <a href="/gia-nhap">Tham gia</a>
      </div>
      <div>
        <h4>Tài khoản</h4>
        <?php if (!empty($session_user['user_id'])): ?>
          <a href="/chuyen-can">Chuyên cần của tôi</a>
          <a href="/don-cua-toi">Đơn của tôi</a>
          <a href="/logout">Đăng xuất</a>
        <?php else: ?>
          <a href="/login">Đăng nhập</a>
          <a href="/register">Đăng ký tài khoản</a>
        <?php endif; ?>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© <?= date('Y') ?> Ca Đoàn Thiên Thần · Giáo xứ Bắc Hòa</p>
    </div>
  </div>
</footer>
