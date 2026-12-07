<?php $redir = $_GET['redirect'] ?? ''; ?>
<style>
.auth-page {
  min-height: calc(100vh - 70px);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2.5rem 1rem;
  background: radial-gradient(circle at 50% 0%, rgba(221, 161, 59, .08), transparent 60%), var(--ivory-50);
}
.auth-box {
  background: #fff;
  border: 1px solid var(--ivory-200);
  border-radius: var(--radius-xl);
  padding: 2.5rem 2.25rem;
  width: 100%;
  max-width: 450px;
  box-shadow: 0 22px 50px -15px rgba(8, 17, 38, .12);
}
.auth-logo { text-align: center; margin-bottom: 1.75rem; }
.auth-logo img {
  width: 66px; height: 66px;
  border-radius: 50%;
  border: 2px solid var(--gold-200);
  object-fit: cover;
  margin: 0 auto .85rem;
  box-shadow: 0 0 0 5px var(--gold-50);
}
.auth-logo .cross-fallback {
  width: 66px; height: 66px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--navy-900), var(--navy-800));
  color: var(--gold-400);
  display: none; align-items: center; justify-content: center;
  font-size: 1.5rem;
  margin: 0 auto .85rem;
}
.auth-logo h1 { font-family: 'Playfair Display', serif; font-size: 1.45rem; font-weight: 700; color: var(--slate-900); }
.auth-logo p  { font-size: .825rem; color: var(--slate-500); margin-top: .25rem; }
.pwd-toggle {
  position: absolute; right: .75rem; top: 50%; transform: translateY(-50%);
  color: var(--slate-400); display: flex; align-items: center; padding: .25rem;
}
.pwd-toggle:hover { color: var(--slate-700); }
.pwd-toggle svg { width: 16px; height: 16px; }
.auth-links { text-align: center; margin-top: 1.25rem; font-size: .84rem; color: var(--slate-500); }
.auth-links a { color: var(--navy-800); font-weight: 600; }
.auth-links a:hover { text-decoration: underline; }
</style>

<div class="auth-page">
  <div class="auth-box">
    <div class="auth-logo">
      <img src="/assets/logo.png" alt="Logo" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"/>
      <div class="cross-fallback">✝</div>
      <h1>Tạo tài khoản mới</h1>
      <p>Tham gia không gian sinh hoạt Ca Đoàn Thiên Thần</p>
    </div>

    <?php if (!empty($error)):  ?><div class="alert alert-danger"><i data-lucide="alert-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if (!empty($success)):?>
      <div class="alert alert-success"><i data-lucide="check-circle-2"></i>
        <div>
          <?= htmlspecialchars($success) ?>
          <div style="margin-top:.65rem"><a href="/verify-otp" class="btn btn-success btn-xs">Nhập mã xác minh OTP →</a></div>
        </div>
      </div>
    <?php endif; ?>

    <?php if (empty($success)): ?>
    <form method="POST" action="/register<?= $redir ? '?redirect=' . urlencode($redir) : '' ?>">
      <?php if ($redir): ?><input type="hidden" name="redirect" value="<?= htmlspecialchars($redir) ?>"/><?php endif; ?>
      <div class="form-group">
        <label class="form-label">Họ và tên <span class="required">*</span></label>
        <div class="input-group">
          <div class="input-icon"><i data-lucide="user"></i></div>
          <input class="form-control" name="name" required maxlength="160" autofocus
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="Nguyễn Văn An"/>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Email <span class="required">*</span></label>
        <div class="input-group">
          <div class="input-icon"><i data-lucide="mail"></i></div>
          <input class="form-control" type="email" name="email" required
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="ban@example.com"/>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Mật khẩu <span class="required">*</span></label>
        <div class="input-group">
          <div class="input-icon"><i data-lucide="lock"></i></div>
          <input class="form-control" type="password" name="password" id="regPwd1" required minlength="8" placeholder="Tối thiểu 8 ký tự" style="padding-right:2.75rem"/>
          <button type="button" onclick="toggleRegPwd('regPwd1', this)" class="pwd-toggle" aria-label="Hiện/ẩn mật khẩu"><i data-lucide="eye"></i></button>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Nhập lại mật khẩu <span class="required">*</span></label>
        <div class="input-group">
          <div class="input-icon"><i data-lucide="lock"></i></div>
          <input class="form-control" type="password" name="password_confirm" id="regPwd2" required placeholder="Nhập lại mật khẩu" style="padding-right:2.75rem"/>
          <button type="button" onclick="toggleRegPwd('regPwd2', this)" class="pwd-toggle" aria-label="Hiện/ẩn mật khẩu"><i data-lucide="eye"></i></button>
        </div>
      </div>
      <button type="submit" class="btn btn-gold btn-full btn-lg" style="margin-top:.5rem">
        <i data-lucide="user-plus"></i> Tạo tài khoản
      </button>
    </form>
    <?php endif; ?>

    <div class="auth-links">Đã có tài khoản? <a href="/login<?= $redir ? '?redirect=' . urlencode($redir) : '' ?>">Đăng nhập</a></div>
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
</script>
