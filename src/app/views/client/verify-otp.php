<div class="auth-shell">
  <div class="auth-panel">
    <div class="sub">
      <h1>Xác minh email</h1>
      <p>Xác nhận địa chỉ email để kích hoạt tài khoản thành viên Ca Đoàn Thiên Thần.</p>
    </div>

    <?php if (!empty($error)):  ?><div class="alert alert-danger"><i data-lucide="alert-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if (!empty($success)):?><div class="alert alert-success"><i data-lucide="check-circle-2"></i><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <form method="POST" action="/verify-otp" id="otpForm">
      <div class="form-group">
        <label class="form-label" for="otpEmail">Email đăng ký</label>
        <div class="input-group">
          <div class="input-icon"><i data-lucide="mail"></i></div>
          <input class="form-control" id="otpEmail" autocomplete="email" type="email" name="email" required
                 value="<?= htmlspecialchars($email ?? '') ?>" placeholder="ban@example.com"/>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label" for="otpCode">Mã xác nhận (OTP)</label>
        <input class="form-control otp-input" id="otpCode" name="otp" required maxlength="10"
               pattern="[0-9]{1,10}" title="Mã xác nhận chỉ được gồm các chữ số từ 0 đến 9."
               inputmode="numeric" autocomplete="one-time-code" placeholder="000000"/>
      </div>
      <button type="submit" class="btn btn-primary btn-full btn-lg" id="otpSubmitBtn">
        <i data-lucide="shield-check"></i> Xác minh tài khoản
      </button>
    </form>

    <div class="auth-links">
      <a href="/login">← Quay về đăng nhập</a>
    </div>
  </div>
</div>

<script>
document.getElementById('otpForm')?.addEventListener('submit', function() {
  const btn = document.getElementById('otpSubmitBtn');
  if (btn) { btn.disabled = true; btn.textContent = 'Đang xác minh…'; }
});
</script>
