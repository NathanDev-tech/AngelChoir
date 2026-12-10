<style>
.auth-shell {
  min-height: calc(100vh - 70px);
  display: flex; align-items: center; justify-content: center;
  padding: 2.25rem 1.25rem;
}
.otp-card {
  background: #fff; border: 1px solid var(--ivory-200);
  border-radius: var(--radius-xl); padding: 2.5rem 2.25rem;
  width: 100%; max-width: 440px; box-shadow: var(--shadow-lg);
}
.otp-head { text-align: center; margin-bottom: 1.75rem; }
.otp-seal {
  width: 64px; height: 64px; border-radius: 50%;
  background: var(--ivory-100); border: 1.5px solid var(--gold-200);
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto .9rem; color: var(--navy-900);
}
.otp-seal svg { width: 28px; height: 28px; color: var(--gold-700); }
.otp-head h1 { font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.85rem; font-weight: 700; color: var(--navy-900); }
.otp-head p  { font-size: .86rem; color: var(--text-muted); margin-top: .35rem; line-height: 1.6; }
.otp-input {
  font-size: 1.5rem; font-weight: 700; text-align: center;
  letter-spacing: .45em; font-variant-numeric: tabular-nums;
}
.auth-links { text-align: center; margin-top: 1.25rem; font-size: .85rem; color: var(--text-muted); }
.auth-links a { color: var(--navy-900); font-weight: 600; }
.auth-links a:hover { text-decoration: underline; }

@media (max-width: 480px) {
  .auth-shell { padding: 1.25rem .85rem; }
  .otp-card { padding: 1.75rem 1.25rem; }
}
</style>

<div class="auth-shell">
  <div class="otp-card">
    <div class="otp-head">
      <div class="otp-seal"><i data-lucide="mail-check"></i></div>
      <h1>Xác minh email OTP</h1>
      <p>Xác nhận địa chỉ email để kích hoạt tài khoản thành viên Ca Đoàn Thiên Thần.</p>
    </div>

    <?php if (!empty($error)):  ?><div class="alert alert-danger"><i data-lucide="alert-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if (!empty($success)):?><div class="alert alert-success"><i data-lucide="check-circle-2"></i><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <form method="POST" action="/verify-otp" id="otpForm">
      <div class="form-group">
        <label class="form-label" for="otpEmail">Email đăng ký</label>
        <div class="input-group">
          <div class="input-icon"><i data-lucide="mail"></i></div>
          <input class="form-control" id="otpEmail" type="email" name="email" required
                 value="<?= htmlspecialchars($email ?? '') ?>" placeholder="ban@example.com"/>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label" for="otpCode">Mã xác nhận (OTP)</label>
        <input class="form-control otp-input" id="otpCode" name="otp" required maxlength="10"
               inputmode="numeric" autofocus placeholder="000000"/>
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
