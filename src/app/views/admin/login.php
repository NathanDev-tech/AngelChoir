<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
  <meta name="theme-color" content="#50182a"/>
  <title>Đăng nhập quản trị — Ca Đoàn Thiên Thần</title>
  <link rel="icon" href="/assets/emblem.webp"/>
  <link rel="preload" as="image" href="/assets/images/choir-sky.webp"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="/assets/admin-login.css?v=20261216-center"/>
</head>
<body>
  <main aria-labelledby="login-title">
    <header>
      <div class="crest" aria-hidden="true">
        <?php for ($side = 0; $side < 2; $side++): ?>
          <?php if ($side === 1): ?>
            <img src="/assets/emblem.webp" alt="" width="82" height="82"/>
          <?php endif; ?>
          <svg viewBox="0 0 100 40" class="flourish">
            <path d="M3 20h59m14 0h21M46 14c9 0 16 0 23-7m-23 19c9 0 16 0 23 7"/>
            <path d="M69 10q0 10 8 10-8 0-8 10 0-10-8-10 8 0 8-10" fill="currentColor"/>
          </svg>
        <?php endfor; ?>
      </div>
      <p class="choir">Ca Đoàn Thiên Thần</p>
      <h1 id="login-title">Đăng nhập quản trị</h1>
      <p class="parish">Giáo xứ Bắc Hòa <span aria-hidden="true">·</span> Giáo phận Xuân Lộc</p>
    </header>
    <?php if (!empty($error)): ?>
      <p class="error" role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post" action="/admin/login">
      <label for="email">Email quản trị</label>
      <div class="field">
        <svg aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>
        <input id="email" name="email" type="email" required autocomplete="username" autocapitalize="none" spellcheck="false"
               value="<?= htmlspecialchars($email ?? '') ?>" placeholder="Nhập địa chỉ email"/>
      </div>
      <label for="pwd">Mật khẩu</label>
      <div class="field">
        <svg aria-hidden="true" viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="3"/><path d="M7 10V7a5 5 0 0 1 10 0v3m-5 5v2"/></svg>
        <input id="pwd" name="password" type="password" autocomplete="current-password" required placeholder="Nhập mật khẩu"/>
        <button id="eyeBtn" type="button" aria-label="Hiện mật khẩu" aria-controls="pwd" aria-pressed="false" hidden>
          <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M2 12q10-16 20 0-10 16-20 0Z"/><circle cx="12" cy="12" r="3"/><path class="slash" d="m3 3 18 18"/></svg>
        </button>
      </div>
      <button class="submit" type="submit">Đăng nhập
        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 12h16m-7-7 7 7-7 7"/></svg>
      </button>
    </form>
    <a class="back" href="/">
      <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M20 12H4m7-7-7 7 7 7"/></svg>
      Về trang ca đoàn
    </a>
  </main>
  <script>
    const toggle = document.getElementById('eyeBtn');
    const password = document.getElementById('pwd');
    toggle.hidden = false;
    toggle.addEventListener('click', () => {
      const visible = password.type === 'password';
      password.type = visible ? 'text' : 'password';
      toggle.setAttribute('aria-pressed', String(visible));
      toggle.setAttribute('aria-label', visible ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
    });
  </script>
</body>
</html>
