<?php $redir = $_GET['redirect'] ?? ''; ?>
<style>
.auth-shell {
  min-height: calc(100vh - 70px);
  display: flex; align-items: center; justify-content: center;
  padding: 2.25rem 1.25rem;
}
.auth-split {
  width: 100%; max-width: 920px;
  display: grid; grid-template-columns: 1fr 1.05fr;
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
.auth-aside-quote {
  margin-top: 2rem; padding-top: 1.15rem; border-top: 1px solid rgba(198, 166, 106, .3);
  font-family: 'Cormorant Garamond', Georgia, serif; font-style: italic; font-size: 1.05rem; color: var(--gold-400);
}

.auth-panel { padding: 2.5rem 2.25rem; display: flex; flex-direction: column; justify-content: center; }
.auth-panel h1 { font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.85rem; font-weight: 700; color: var(--navy-900); margin-bottom: .25rem; }
.auth-panel .sub { font-size: .875rem; color: var(--text-muted); margin-bottom: 1.65rem; }
.pwd-toggle {
  position: absolute; right: .75rem; top: 50%; transform: translateY(-50%);
  color: var(--text-soft); display: flex; align-items: center; padding: .25rem;
}
.pwd-toggle:hover { color: var(--navy-900); }
.pwd-toggle svg { width: 16px; height: 16px; }
.auth-links { text-align: center; margin-top: 1.25rem; font-size: .85rem; color: var(--text-muted); line-height: 1.9; }
.auth-links a { color: var(--navy-900); font-weight: 600; }
.auth-links a:hover { text-decoration: underline; }

@media (max-width: 820px) {
  .auth-split { grid-template-columns: 1fr; max-width: 460px; }
  .auth-aside { padding: 1.75rem 1.5rem; }
  .auth-aside-quote, .auth-aside p { display: none; }
  .auth-aside-logo { margin-bottom: .75rem; }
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
        <h2>Không gian sinh hoạt thành viên</h2>
        <p>Theo dõi lịch tập hát, lịch phụng vụ, thông báo từ Ban Điều Hành và bảng chuyên cần cá nhân của bạn.</p>
      </div>
      <div class="auth-aside-quote">“Laudate Dominum in chordis et organo”</div>
    </div>

    <div class="auth-panel">
      <h1>Đăng nhập</h1>
      <p class="sub">Dành cho thành viên và ứng viên Ca Đoàn Thiên Thần</p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><i data-lucide="alert-circle"></i><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="/login<?= $redir ? '?redirect=' . urlencode($redir) : '' ?>" id="loginForm">
        <?php if ($redir): ?><input type="hidden" name="redirect" value="<?= htmlspecialchars($redir) ?>"/><?php endif; ?>
        <div class="form-group">
          <label class="form-label" for="loginEmail">Email</label>
          <div class="input-group">
            <div class="input-icon"><i data-lucide="mail"></i></div>
            <input class="form-control" id="loginEmail" type="email" name="email" required autofocus
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                   placeholder="ban@example.com"/>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label" for="pwd">Mật khẩu</label>
          <div class="input-group">
            <div class="input-icon"><i data-lucide="lock"></i></div>
            <input class="form-control" type="password" name="password" required id="pwd"
                   placeholder="••••••••" style="padding-right:2.75rem"/>
            <button type="button" onclick="togglePwd('pwd', this)" class="pwd-toggle" aria-label="Hiện hoặc ẩn mật khẩu">
              <i data-lucide="eye"></i>
            </button>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-full btn-lg" id="loginSubmitBtn" style="margin-top:.35rem">
          <i data-lucide="log-in"></i> Đăng nhập
        </button>
      </form>

      <div class="divider-text">hoặc</div>

      <div class="auth-links">
        Chưa có tài khoản? <a href="/register<?= $redir ? '?redirect=' . urlencode($redir) : '' ?>">Đăng ký ngay</a><br/>
        <a href="/verify-otp" style="font-size:.8rem;color:var(--text-muted);font-weight:500">Xác minh email bằng mã OTP</a>
      </div>
    </div>
  </div>
</div>

<script>
function togglePwd(id, btn) {
  const f = document.getElementById(id);
  const show = f.type === 'password';
  f.type = show ? 'text' : 'password';
  btn.innerHTML = show ? '<i data-lucide="eye-off"></i>' : '<i data-lucide="eye"></i>';
  lucide.createIcons();
}
document.getElementById('loginForm')?.addEventListener('submit', function() {
  const btn = document.getElementById('loginSubmitBtn');
  if (btn) { btn.disabled = true; btn.textContent = 'Đang xử lý…'; }
});
</script>
