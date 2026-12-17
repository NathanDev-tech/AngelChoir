<?php $redir = $_GET['redirect'] ?? ''; ?>
<div class="auth-shell">
  <div class="auth-panel">
    <h1>Đăng nhập</h1>
    <p class="sub">Dùng tài khoản ca đoàn để xem thông báo và chuyên cần.</p>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><i data-lucide="alert-circle"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/login<?= $redir ? '?redirect=' . urlencode($redir) : '' ?>" id="loginForm">
      <?php if ($redir): ?><input type="hidden" name="redirect" value="<?= htmlspecialchars($redir) ?>"/><?php endif; ?>
      <div class="form-group">
        <label class="form-label" for="loginEmail">Email</label>
        <div class="input-group">
          <div class="input-icon"><i data-lucide="mail"></i></div>
          <input class="form-control" id="loginEmail" autocomplete="username" type="email" name="email" required
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                 placeholder="ban@example.com"/>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label" for="pwd">Mật khẩu</label>
        <div class="input-group">
          <div class="input-icon"><i data-lucide="lock"></i></div>
          <input class="form-control" type="password" name="password" required id="pwd" autocomplete="current-password"
                 placeholder="••••••••" style="padding-right:2.75rem"/>
          <button type="button" class="pwd-toggle" aria-controls="pwd" aria-label="Hiện mật khẩu">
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
      <a href="/verify-otp" style="font-size: .875rem;color:var(--text-muted);font-weight:500">Xác minh email bằng mã OTP</a>
    </div>
  </div>
</div>

<script defer src="/assets/password.js?v=20261217"></script>
<script>
document.getElementById('loginForm')?.addEventListener('submit', function() {
  const btn = document.getElementById('loginSubmitBtn');
  if (btn) { btn.disabled = true; btn.textContent = 'Đang xử lý…'; }
});
</script>
