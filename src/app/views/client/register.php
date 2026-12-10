<?php $redir = $_GET['redirect'] ?? ''; ?>
<style>
.auth-shell {
  min-height: calc(100vh - 70px);
  display: flex; align-items: center; justify-content: center;
  padding: 2.25rem 1.25rem;
}
.auth-split {
  width: 100%; max-width: 940px;
  display: grid; grid-template-columns: .95fr 1.15fr;
  background: #fff; border: 1px solid var(--ivory-200);
  border-radius: var(--radius-xl); overflow: hidden;
  box-shadow: var(--shadow-lg);
}
.auth-aside {
  position: relative; background: var(--navy-900); color: #fff;
  padding: 2.75rem 2.25rem; display: flex; flex-direction: column; justify-content: space-between;
}
.auth-aside-art { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .55; pointer-events: none; }
.auth-aside > *:not(.auth-aside-art) { position: relative; z-index: 2; }
.auth-aside-logo { display: flex; align-items: center; gap: .75rem; margin-bottom: 2rem; }
.auth-aside-logo img { width: 50px; height: 50px; border-radius: 50%; border: 1.5px solid var(--gold-500); background: #fff; object-fit: cover; }
.auth-aside-logo strong { display: block; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.25rem; }
.auth-aside-logo small { display: block; font-size: .74rem; color: var(--gold-400); }
.auth-aside h2 { font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2rem; font-weight: 700; line-height: 1.15; margin-bottom: .85rem; }
.auth-aside p { font-size: .9rem; color: rgba(255, 255, 255, .78); line-height: 1.7; }
.auth-aside-list { margin-top: 1.5rem; display: flex; flex-direction: column; gap: .6rem; font-size: .84rem; color: rgba(255, 255, 255, .84); }
.auth-aside-list div { display: flex; align-items: center; gap: .55rem; }
.auth-aside-list svg { width: 15px; height: 15px; color: var(--gold-400); flex-shrink: 0; }

.auth-panel { padding: 2.35rem 2.25rem; }
.auth-panel h1 { font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.85rem; font-weight: 700; color: var(--navy-900); margin-bottom: .25rem; }
.auth-panel .sub { font-size: .875rem; color: var(--text-muted); margin-bottom: 1.5rem; }
.pwd-toggle {
  position: absolute; right: .75rem; top: 50%; transform: translateY(-50%);
  color: var(--text-soft); display: flex; align-items: center; padding: .25rem;
}
.pwd-toggle:hover { color: var(--navy-900); }
.pwd-toggle svg { width: 16px; height: 16px; }
.auth-links { text-align: center; margin-top: 1.25rem; font-size: .85rem; color: var(--text-muted); }
.auth-links a { color: var(--navy-900); font-weight: 600; }
.auth-links a:hover { text-decoration: underline; }

@media (max-width: 820px) {
  .auth-split { grid-template-columns: 1fr; max-width: 480px; }
  .auth-aside { padding: 1.65rem 1.5rem; }
  .auth-aside p, .auth-aside-list { display: none; }
  .auth-aside-logo { margin-bottom: .65rem; }
  .auth-aside h2 { font-size: 1.5rem; margin-bottom: 0; }
}
@media (max-width: 480px) {
  .auth-shell { padding: 1.25rem .85rem; }
  .auth-panel { padding: 1.65rem 1.25rem; }
}
</style>

<div class="auth-shell">
  <div class="auth-split">
    <div class="auth-aside">
      <img src="/assets/images/hero-sanctuary.svg?v=20261209" alt="" class="auth-aside-art" aria-hidden="true"/>
      <div>
        <div class="auth-aside-logo">
          <img src="/assets/logo.png" alt="Logo Ca Đoàn Thiên Thần" onerror="this.style.display='none'"/>
          <div>
            <strong>Ca Đoàn Thiên Thần</strong>
            <small>Giáo xứ Bắc Hòa · Xuân Lộc</small>
          </div>
        </div>
        <h2>Tạo tài khoản thành viên</h2>
        <p>Đăng ký tài khoản để nhận thông báo lịch tập hát, xem chuyên cần và nộp đơn gia nhập ca đoàn.</p>
        <div class="auth-aside-list">
          <div><i data-lucide="check-circle-2"></i> Nhận thông báo từ Ban Điều Hành</div>
          <div><i data-lucide="check-circle-2"></i> Tra cứu lịch phụng vụ &amp; phiếu bài hát</div>
          <div><i data-lucide="check-circle-2"></i> Gửi đơn gia nhập trực tuyến</div>
        </div>
      </div>
    </div>

    <div class="auth-panel">
      <h1>Đăng ký tài khoản</h1>
      <p class="sub">Điền thông tin bên dưới để bắt đầu</p>

      <?php if (!empty($error)):  ?><div class="alert alert-danger"><i data-lucide="alert-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
      <?php if (!empty($success)):?>
        <div class="alert alert-success"><i data-lucide="check-circle-2"></i>
          <div>
            <?= htmlspecialchars($success) ?>
            <div style="margin-top:.65rem"><a href="/verify-otp<?= !empty($_POST['email']) ? '?email=' . urlencode($_POST['email']) : '' ?>" class="btn btn-success btn-xs">Nhập mã xác minh OTP →</a></div>
          </div>
        </div>
      <?php endif; ?>

      <?php if (empty($success)): ?>
      <form method="POST" action="/register<?= $redir ? '?redirect=' . urlencode($redir) : '' ?>" id="regForm">
        <?php if ($redir): ?><input type="hidden" name="redirect" value="<?= htmlspecialchars($redir) ?>"/><?php endif; ?>
        <div class="form-group">
          <label class="form-label" for="regName">Họ và tên <span class="required">*</span></label>
          <div class="input-group">
            <div class="input-icon"><i data-lucide="user"></i></div>
            <input class="form-control" id="regName" name="name" required maxlength="160" autofocus
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="Nguyễn Văn An"/>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label" for="regEmail">Email <span class="required">*</span></label>
          <div class="input-group">
            <div class="input-icon"><i data-lucide="mail"></i></div>
            <input class="form-control" id="regEmail" type="email" name="email" required
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="ban@example.com"/>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label" for="regPwd1">Mật khẩu <span class="required">*</span></label>
          <div class="input-group">
            <div class="input-icon"><i data-lucide="lock"></i></div>
            <input class="form-control" type="password" name="password" id="regPwd1" required minlength="8" placeholder="Tối thiểu 8 ký tự" style="padding-right:2.75rem"/>
            <button type="button" onclick="toggleRegPwd('regPwd1', this)" class="pwd-toggle" aria-label="Hiện hoặc ẩn mật khẩu"><i data-lucide="eye"></i></button>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label" for="regPwd2">Xác nhận mật khẩu <span class="required">*</span></label>
          <div class="input-group">
            <div class="input-icon"><i data-lucide="lock"></i></div>
            <input class="form-control" type="password" name="password_confirm" id="regPwd2" required placeholder="Nhập lại mật khẩu" style="padding-right:2.75rem"/>
            <button type="button" onclick="toggleRegPwd('regPwd2', this)" class="pwd-toggle" aria-label="Hiện hoặc ẩn mật khẩu"><i data-lucide="eye"></i></button>
          </div>
        </div>
        <button type="submit" class="btn btn-gold btn-full btn-lg" id="regSubmitBtn" style="margin-top:.35rem">
          <i data-lucide="user-plus"></i> Tạo tài khoản
        </button>
      </form>
      <?php endif; ?>

      <div class="auth-links">Đã có tài khoản? <a href="/login<?= $redir ? '?redirect=' . urlencode($redir) : '' ?>">Quay về đăng nhập</a></div>
    </div>
  </div>
</div>

<script>
function toggleRegPwd(id, btn) {
  const f = document.getElementById(id);
  const show = f.type === 'password';
  f.type = show ? 'text' : 'password';
  btn.innerHTML = show ? '<i data-lucide="eye-off"></i>' : '<i data-lucide="eye"></i>';
  lucide.createIcons();
}
document.getElementById('regForm')?.addEventListener('submit', function(e) {
  const p1 = document.getElementById('regPwd1').value;
  const p2 = document.getElementById('regPwd2').value;
  if (p1 !== p2) {
    e.preventDefault();
    alert('Hai mật khẩu chưa khớp. Vui lòng kiểm tra lại.');
    return;
  }
  const btn = document.getElementById('regSubmitBtn');
  if (btn) { btn.disabled = true; btn.textContent = 'Đang tạo tài khoản…'; }
});
</script>
