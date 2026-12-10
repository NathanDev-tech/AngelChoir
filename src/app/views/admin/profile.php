<div class="page-header">
  <div class="page-header-left">
    <h1>Hồ sơ của tôi</h1>
    <p>Thông tin tài khoản Ban Điều Hành Ca Đoàn Thiên Thần</p>
  </div>
</div>

<div style="max-width:540px">
  <div class="card">
    <div class="card-body">
      <div style="display:flex;align-items:center;gap:1.25rem;padding-bottom:1.5rem;border-bottom:1px solid var(--slate-100);margin-bottom:1.5rem">
        <div style="width:66px;height:66px;border-radius:50%;background:linear-gradient(135deg,var(--navy-900),var(--gold-600));color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.55rem;font-weight:800;flex-shrink:0">
          <?= mb_strtoupper(mb_substr($session_user['name'] ?: 'A', 0, 1)) ?>
        </div>
        <div>
          <div style="font-family:'Cormorant Garamond',Georgia,serif;font-size:1.3rem;font-weight:700;color:var(--slate-900)"><?= htmlspecialchars($session_user['name'] ?? '') ?></div>
          <div style="font-size:.85rem;color:var(--slate-500);margin-top:.2rem"><?= htmlspecialchars($session_user['email'] ?? '') ?></div>
          <span class="badge badge-gold" style="margin-top:.55rem"><i data-lucide="shield-check"></i> Ban Điều Hành</span>
        </div>
      </div>

      <table style="width:100%;font-size:.875rem;border-collapse:collapse">
        <tr><td style="color:var(--slate-500);padding:.55rem 0;width:120px;font-weight:600">Họ tên</td><td style="font-weight:600;color:var(--slate-900)"><?= htmlspecialchars($session_user['name'] ?? '') ?></td></tr>
        <tr><td style="color:var(--slate-500);padding:.55rem 0;font-weight:600">Email</td><td><?= htmlspecialchars($session_user['email'] ?? '') ?></td></tr>
        <tr><td style="color:var(--slate-500);padding:.55rem 0;font-weight:600">Vai trò</td><td><span class="badge badge-gold">Admin</span></td></tr>
        <tr><td style="color:var(--slate-500);padding:.55rem 0;font-weight:600">User ID</td><td style="font-size:.75rem;color:var(--slate-400);font-family:monospace;word-break:break-all"><?= htmlspecialchars($session_user['user_id'] ?? '') ?></td></tr>
      </table>

      <div class="divider"></div>
      <a href="/admin/logout" class="btn btn-danger w-full"><i data-lucide="log-out"></i> Đăng xuất tài khoản</a>
    </div>
  </div>
</div>
