<?php $redir = $_GET['redirect'] ?? ''; ?>
<div class="auth-shell">
  <div class="auth-panel">
    <h1>Đăng ký tài khoản</h1>
    <p class="sub">Tạo tài khoản để gửi đơn gia nhập và theo dõi lịch sinh hoạt.</p>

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
          <input class="form-control" id="regName" autocomplete="name" name="name" required maxlength="160" autofocus
                 pattern=".*[^\s\p{Cf}].*" title="Họ tên không được chỉ gồm khoảng trắng."
                 value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="Nguyễn Văn An"/>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label" for="regEmail">Email <span class="required">*</span></label>
        <div class="input-group">
          <div class="input-icon"><i data-lucide="mail"></i></div>
          <input class="form-control" id="regEmail" autocomplete="email" type="email" name="email" required
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="ban@example.com"/>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label" for="regPwd1">Mật khẩu <span class="required">*</span></label>
        <div class="input-group">
          <div class="input-icon"><i data-lucide="lock"></i></div>
          <input class="form-control" type="password" name="password" id="regPwd1" autocomplete="new-password" required minlength="8" placeholder="Tối thiểu 8 ký tự" style="padding-right:2.75rem"/>
          <button type="button" class="pwd-toggle" aria-controls="regPwd1" aria-label="Hiện mật khẩu"><i data-lucide="eye"></i></button>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label" for="regPwd2">Xác nhận mật khẩu <span class="required">*</span></label>
        <div class="input-group">
          <div class="input-icon"><i data-lucide="lock"></i></div>
          <input class="form-control" type="password" name="password_confirm" id="regPwd2" autocomplete="new-password" required placeholder="Nhập lại mật khẩu" style="padding-right:2.75rem"/>
          <button type="button" class="pwd-toggle" aria-controls="regPwd2" aria-label="Hiện mật khẩu"><i data-lucide="eye"></i></button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-full btn-lg" id="regSubmitBtn" style="margin-top:.35rem">
        <i data-lucide="user-plus"></i> Tạo tài khoản
      </button>
    </form>
    <?php endif; ?>

    <div class="auth-links">Đã có tài khoản? <a href="/login<?= $redir ? '?redirect=' . urlencode($redir) : '' ?>">Quay về đăng nhập</a></div>
  </div>
</div>

<script defer src="/assets/password.js?v=20261217"></script>
<script>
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
