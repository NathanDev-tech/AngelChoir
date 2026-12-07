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
  max-width: 420px;
  box-shadow: 0 22px 50px -15px rgba(8, 17, 38, .12);
}
.auth-logo { text-align: center; margin-bottom: 1.85rem; }
.auth-logo .otp-icon {
  width: 68px; height: 68px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--navy-100), var(--navy-50));
  border: 2px solid var(--navy-200);
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto .875rem;
  color: var(--navy-900);
}
.auth-logo .otp-icon svg { width: 30px; height: 30px; }
.auth-logo h1 { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; color: var(--slate-900); }
.auth-logo p  { font-size: .825rem; color: var(--slate-500); margin-top: .25rem; }
.otp-input { font-size: 1.45rem; font-weight: 800; text-align: center; letter-spacing: .45em; font-variant-numeric: tabular-nums; }
.auth-links { text-align: center; margin-top: 1.25rem; font-size: .84rem; color: var(--slate-500); }
.auth-links a { color: var(--navy-800); font-weight: 600; }
.auth-links a:hover { text-decoration: underline; }
</style>

<div class="auth-page">
  <div class="auth-box">
    <div class="auth-logo">
      <div class="otp-icon"><i data-lucide="mail-check"></i></div>
      <h1>Xác minh email</h1>
      <p>Nhập mã xác nhận đã được gửi đến hộp thư của bạn</p>
    </div>

    <?php if (!empty($error)):  ?><div class="alert alert-danger"><i data-lucide="alert-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if (!empty($success)):?><div class="alert alert-success"><i data-lucide="check-circle-2"></i><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <form method="POST" action="/verify-otp">
      <div class="form-group">
        <label class="form-label">Email</label>
        <div class="input-group">
          <div class="input-icon"><i data-lucide="mail"></i></div>
          <input class="form-control" type="email" name="email" required
                 value="<?= htmlspecialchars($email ?? '') ?>" placeholder="ban@example.com"/>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Mã xác nhận</label>
        <input class="form-control otp-input" name="otp" required maxlength="10"
               inputmode="numeric" autofocus placeholder="000000"/>
      </div>
      <button type="submit" class="btn btn-primary btn-full btn-lg">
        <i data-lucide="shield-check"></i> Xác minh tài khoản
      </button>
    </form>
    <div class="auth-links"><a href="/login">← Quay về đăng nhập</a></div>
  </div>
</div>
