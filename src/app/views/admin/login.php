<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
  <meta name="theme-color" content="#50182a"/>
  <title>Đăng nhập quản trị — Ca Đoàn Thiên Thần</title>
  <link rel="icon" href="/assets/emblem.webp"/>
  <link rel="preload" as="image" href="/assets/images/angel-choir.webp"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="/assets/admin-login.css?v=20261216"/>
</head>
<body>
  <header class="art">
    <img src="/assets/images/angel-choir.webp" alt="" fetchpriority="high"/>
    <div class="identity">
      <div class="ornament" aria-hidden="true">✦</div>
      <p>Ca Đoàn Thiên Thần</p>
      <span>Giáo xứ Bắc Hòa <b aria-hidden="true">·</b> Giáo phận Xuân Lộc</span>
    </div>
  </header>
  <main>
    <a class="back" href="/">
      <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M20 12H4m7-7-7 7 7 7"/></svg>
      Trang ca đoàn
    </a>
    <section aria-labelledby="login-title">
      <img class="emblem" src="/assets/emblem.webp" alt="" width="78" height="78"/>
      <h1 id="login-title">Đăng nhập quản trị</h1>
      <p class="intro">Dành cho Ban Điều Hành ca đoàn</p>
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
    </section>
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
