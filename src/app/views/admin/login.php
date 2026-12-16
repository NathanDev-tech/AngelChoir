<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Đăng nhập Quản trị — Ca Đoàn Thiên Thần</title>
  <link rel="icon" href="/assets/emblem.webp"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet"/>
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
  <link rel="stylesheet" href="/assets/design-system.css?v=20261216"/>
  <style>
    body {
      min-height: 100vh;
      display: flex;
      background: var(--navy-900);
      position: relative;
    }
    .login-bg-art {
      position: fixed;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: .22;
      object-position: 77% center;
      pointer-events: none;
    }
    .login-split {
      display: flex;
      width: 100%;
      min-height: 100vh;
      position: relative;
      z-index: 1;
    }
    .login-brand {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 3rem 2.5rem;
      text-align: center;
    }
    .login-brand img {
      width: 108px; height: 108px;
      border-radius: 50%;
      border: 3px solid rgba(244, 190, 94, .45);
      box-shadow: 0 0 0 8px rgba(244, 190, 94, .08), 0 20px 40px rgba(0, 0, 0, .35);
      object-fit: cover;
      margin-bottom: 1.5rem;
    }
    .login-brand .cross-fallback {
      width: 108px; height: 108px;
      border-radius: 50%;
      background: rgba(255, 255, 255, .08);
      border: 3px solid rgba(244, 190, 94, .45);
      color: var(--gold-400);
      display: none; align-items: center; justify-content: center;
      font-size: 2.5rem;
      margin-bottom: 1.5rem;
    }
    .login-brand h1 {
      font-family: 'Cormorant Garamond', Georgia, serif;
      font-size: 2.1rem;
      font-weight: 800;
      color: #fff;
      line-height: 1.15;
      margin-bottom: .5rem;
    }
    .login-brand .sub { font-size: .88rem; color: rgba(255, 255, 255, .85); line-height: 1.6; }
    .login-brand .sub strong { color: var(--gold-400); display: block; margin-top: .35rem; font-weight: 600; }
    .brand-divider { width: 52px; height: 2px; background: linear-gradient(90deg, transparent, var(--gold-400), transparent); margin: 1.5rem auto; }
    .brand-features { display: flex; flex-direction: column; gap: .65rem; text-align: left; width: 100%; max-width: 290px; }
    .brand-feature { display: flex; align-items: center; gap: .75rem; font-size: .84rem; color: rgba(255, 255, 255, .92); }
    .brand-feature .feat-icon {
      width: 34px; height: 34px;
      border-radius: var(--radius);
      background: rgba(255, 255, 255, .08);
      border: 1px solid rgba(255, 255, 255, .12);
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
      color: var(--gold-400);
    }
    .brand-feature .feat-icon svg { width: 15px; height: 15px; }

    .login-form-panel {
      width: 470px;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
      flex-shrink: 0;
    }
    .login-box {
      background: #fff;
      border-radius: var(--radius-xl);
      padding: 2.5rem;
      width: 100%;
      box-shadow: 0 30px 80px rgba(0, 0, 0, .4);
    }
    .login-box-header { margin-bottom: 1.85rem; }
    .login-box-header .back-link {
      display: inline-flex; align-items: center; gap: .4rem;
      font-size: .8rem; color: var(--slate-500);
      margin-bottom: 1.15rem;
      font-weight: 500;
    }
    .login-box-header .back-link:hover { color: var(--navy-800); }
    .login-box-header .back-link svg { width: 14px; height: 14px; }
    .login-box-header h2 { font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: var(--slate-900); margin-bottom: .3rem; }
    .login-box-header p { font-size: .84rem; color: var(--slate-500); }

    .pwd-toggle {
      position: absolute; right: .75rem; top: 50%; transform: translateY(-50%);
      color: var(--slate-400); display: flex; align-items: center; padding: .25rem;
    }
    .pwd-toggle:hover { color: var(--slate-700); }
    .pwd-toggle svg { width: 16px; height: 16px; }

    @media (max-width: 820px) {
      .login-brand { display: none; }
      .login-box { max-width: 430px; padding: 1.7rem 1.25rem; }
      .login-form-panel { width: 100%; padding: 1.25rem; }
    }
  </style>
</head>
<body>
<img src="/assets/images/angel-choir.webp" alt="" class="login-bg-art" aria-hidden="true"/>
<div class="login-split">
  <div class="login-brand">
    <img src="/assets/emblem.webp" alt="Ca Đoàn Thiên Thần"
         onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"/>
    <div class="cross-fallback">✝</div>
    <h1>Ca Đoàn Thiên Thần</h1>
    <div class="sub">
      Cổng Quản trị Ban Điều Hành<br/>
      <strong>Giáo xứ Bắc Hòa · Giáo phận Xuân Lộc</strong>
    </div>
    <div class="brand-divider"></div>
    <div class="brand-features">
      <div class="brand-feature"><div class="feat-icon"><i data-lucide="users"></i></div> Quản lý Ca viên &amp; Phân bè</div>
      <div class="brand-feature"><div class="feat-icon"><i data-lucide="calendar-days"></i></div> Lịch tập hát &amp; Phiếu bài phụng vụ</div>
      <div class="brand-feature"><div class="feat-icon"><i data-lucide="check-circle-2"></i></div> Điểm danh &amp; Thống kê chuyên cần</div>
      <div class="brand-feature"><div class="feat-icon"><i data-lucide="bell"></i></div> Thông báo &amp; Duyệt đơn gia nhập</div>
    </div>
  </div>

  <div class="login-form-panel">
    <div class="login-box">
      <div class="login-box-header">
        <a href="/" class="back-link"><i data-lucide="arrow-left"></i> Về trang ca đoàn</a>
        <h2>Đăng nhập Quản trị</h2>
        <p>Khu vực dành riêng cho Ban Điều Hành</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><i data-lucide="alert-circle"></i><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="/admin/login">
        <div class="form-group">
          <label class="form-label">Email quản trị</label>
          <div class="input-group">
            <div class="input-icon"><i data-lucide="mail"></i></div>
            <input class="form-control" type="email" name="email" required autofocus
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                   placeholder="admin@cadoan.com"/>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Mật khẩu</label>
          <div class="input-group">
            <div class="input-icon"><i data-lucide="lock"></i></div>
            <input class="form-control" type="password" name="password" required id="pwd"
                   placeholder="••••••••" style="padding-right:2.75rem"/>
            <button type="button" onclick="togglePwd()" class="pwd-toggle" id="eyeBtn" aria-label="Hiện/ẩn mật khẩu">
              <i data-lucide="eye"></i>
            </button>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:.5rem">
          <i data-lucide="shield-check"></i> Đăng nhập Ban Điều Hành
        </button>
      </form>

      <p style="text-align:center;margin-top:1.5rem;font-size:.76rem;color:var(--slate-400)">
        Chỉ dành cho tài khoản Ban Điều Hành đã được cấp quyền.
      </p>
    </div>
  </div>
</div>

<script>
  lucide.createIcons();
  function togglePwd() {
    const f = document.getElementById('pwd');
    const b = document.getElementById('eyeBtn');
    const show = f.type === 'password';
    f.type = show ? 'text' : 'password';
    b.innerHTML = show ? '<i data-lucide="eye-off"></i>' : '<i data-lucide="eye"></i>';
    lucide.createIcons();
  }
</script>
</body>
</html>
