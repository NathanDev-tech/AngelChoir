<style>
.apply-wrap { max-width: 920px; margin: 0 auto; padding: 2.5rem 1.5rem 3.5rem; }
.apply-hero-card {
  position: relative;
  overflow: hidden;
  border-radius: var(--radius-xl);
  background: var(--navy-900);
  padding: 2.25rem;
  margin-bottom: 1.75rem;
  display: grid;
  grid-template-columns: 1.3fr .9fr;
  gap: 1.75rem;
  align-items: center;
  border: 1px solid rgba(198, 166, 106, .35);
  box-shadow: var(--shadow-md);
}
.apply-hero-card .hero-text { color: #fff; }
.apply-hero-card .eyebrow {
  display: inline-flex; align-items: center; gap: .4rem;
  font-size: .72rem; font-weight: 700; color: var(--gold-400);
  text-transform: uppercase; letter-spacing: .08em; margin-bottom: .75rem;
}
.apply-hero-card h1 {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: 2.15rem; font-weight: 700; color: #fff; line-height: 1.15; margin-bottom: .65rem;
}
.apply-hero-card p { font-size: .9rem; color: rgba(255, 255, 255, .74); line-height: 1.7; }
.apply-hero-card img {
  width: 100%; border-radius: 14px;
  border: 1px solid rgba(244, 190, 94, .22);
  box-shadow: 0 18px 36px rgba(0, 0, 0, .35);
}

.steps-strip {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: .75rem;
  margin-bottom: 1.5rem;
}
.step-item {
  background: #fff;
  border: 1px solid var(--ivory-200);
  border-radius: var(--radius-lg);
  padding: 1rem;
  display: flex;
  align-items: flex-start;
  gap: .7rem;
}
.step-num {
  width: 26px; height: 26px;
  border-radius: 50%;
  background: var(--navy-900);
  color: var(--gold-400);
  font-size: .75rem; font-weight: 800;
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.step-item strong { display: block; font-size: .825rem; color: var(--slate-900); margin-bottom: .15rem; }
.step-item span { display: block; font-size: .74rem; color: var(--slate-500); line-height: 1.45; }

.voice-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: .75rem; margin-bottom: 1.75rem; }
.voice-card {
  padding: .95rem 1rem;
  border-radius: var(--radius-lg);
  border: 1px solid var(--ivory-200);
  background: #fff;
  display: flex;
  align-items: center;
  gap: .75rem;
  box-shadow: var(--shadow-xs);
}
.voice-card .vp-dot {
  width: 34px; height: 34px;
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-weight: 800;
  flex-shrink: 0;
}
.voice-card strong { font-size: .86rem; font-weight: 700; color: var(--slate-900); display: block; }
.voice-card span { font-size: .72rem; color: var(--slate-500); }

.apply-auth-box {
  text-align: center;
  padding: 2.75rem 2rem;
  border: 1.5px dashed var(--ivory-200);
  border-radius: var(--radius-xl);
  background: #fff;
  box-shadow: var(--shadow-sm);
}
.apply-auth-box p { font-size: .9rem; color: var(--slate-600); margin-bottom: 1.35rem; max-width: 380px; margin-left: auto; margin-right: auto; }
.apply-auth-box .actions { display: flex; gap: .75rem; justify-content: center; flex-wrap: wrap; }

@media (max-width: 780px) {
  .apply-hero-card { grid-template-columns: 1fr; padding: 1.75rem; }
  .voice-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
  .steps-strip, .voice-grid { grid-template-columns: 1fr; }
}
</style>

<div class="apply-wrap">
  <div class="apply-hero-card">
    <div class="hero-text">
      <div class="eyebrow"><i data-lucide="music-4" style="width:14px;height:14px"></i> Tuyển ca viên mới</div>
      <h1>Gia nhập Ca Đoàn Thiên Thần</h1>
      <p>Hãy để lại thông tin để Ban Điều Hành liên hệ, sắp xếp buổi gặp gỡ làm quen và phân bè phù hợp với chất giọng của bạn.</p>
    </div>
    <div>
      <img src="/assets/images/angel-choir.webp" style="aspect-ratio:1.65;object-fit:cover;object-position:right" alt="Ba thiên thần hát thánh ca"/>
    </div>
  </div>

  <!-- 3-step process -->
  <div class="steps-strip">
    <div class="step-item">
      <div class="step-num">1</div>
      <div><strong>Nộp đơn</strong><span>Điền họ tên, SĐT và chia sẻ nguyện vọng.</span></div>
    </div>
    <div class="step-item">
      <div class="step-num">2</div>
      <div><strong>Gặp gỡ</strong><span>Ban Điều Hành liên hệ hẹn buổi thử giọng nhẹ.</span></div>
    </div>
    <div class="step-item">
      <div class="step-num">3</div>
      <div><strong>Xếp bè</strong><span>Tập hát vào <?= WeeklySchedule::summary('rehearsal') ?>.</span></div>
    </div>
  </div>

  <!-- Voice Info -->
  <div class="voice-grid">
    <div class="voice-card"><div class="vp-dot" style="background:#FDF2F8;color:#BE185D">S</div><div><strong>Soprano</strong><span>Nữ cao</span></div></div>
    <div class="voice-card"><div class="vp-dot" style="background:#F5F3FF;color:#6D28D9">A</div><div><strong>Alto</strong><span>Nữ trầm</span></div></div>
    <div class="voice-card"><div class="vp-dot" style="background:#EFF6FF;color:#1D4ED8">T</div><div><strong>Tenor</strong><span>Nam cao</span></div></div>
    <div class="voice-card"><div class="vp-dot" style="background:#ECFDF5;color:#047857">B</div><div><strong>Bass</strong><span>Nam trầm</span></div></div>
  </div>

  <?php if (!empty($error)):  ?><div class="alert alert-danger"><i data-lucide="alert-circle"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if (!empty($success)):?>
    <div class="alert alert-success"><i data-lucide="check-circle-2"></i>
      <div>
        <?= htmlspecialchars($success) ?>
        <div style="margin-top:.5rem"><a href="/don-cua-toi" class="btn btn-success btn-xs">Theo dõi trạng thái đơn →</a></div>
      </div>
    </div>
  <?php endif; ?>

  <?php if (!empty($session_user['user_id'])): ?>
    <?php if (empty($success)): ?>
    <div class="card">
      <div class="card-header">
        <div class="card-title">
          <div class="icon-wrap" style="background:var(--gold-50);color:var(--gold-700)"><i data-lucide="file-text"></i></div>
          Phiếu đăng ký gia nhập
        </div>
      </div>
      <div class="card-body">
        <form method="POST">
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Họ và tên <span class="required">*</span></label>
              <div class="input-group">
                <div class="input-icon"><i data-lucide="user"></i></div>
                <input class="form-control" name="name" required maxlength="160"
                       value="<?= htmlspecialchars($_POST['name'] ?? $default_name ?? '') ?>"
                       placeholder="Nguyễn Văn An"/>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Số điện thoại <span class="required">*</span></label>
              <div class="input-group">
                <div class="input-icon"><i data-lucide="phone"></i></div>
                <input class="form-control" type="tel" name="phone" required maxlength="40"
                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                       placeholder="0901 234 567"/>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Nguyện vọng &amp; kinh nghiệm âm nhạc <span class="required">*</span></label>
            <textarea class="form-control" name="motivation" required maxlength="5000" style="min-height:140px"
                      placeholder="Chia sẻ đôi nét về bản thân, lý do muốn gia nhập ca đoàn, từng sinh hoạt ca đoàn hoặc biết nhạc lý/nhạc cụ (nếu có)…"><?= htmlspecialchars($_POST['motivation'] ?? '') ?></textarea>
          </div>
          <button type="submit" class="btn btn-gold btn-full btn-lg">
            <i data-lucide="send"></i> Gửi đơn gia nhập
          </button>
        </form>
      </div>
    </div>
    <?php endif; ?>
    <p style="text-align:center;margin-top:1.15rem;font-size:.85rem;color:var(--slate-500)">
      <a href="/don-cua-toi" style="color:var(--navy-800);font-weight:600">Xem lịch sử đơn của tôi →</a>
    </p>
  <?php else: ?>
    <div class="apply-auth-box">
      <div class="empty-icon" style="margin:0 auto 1rem"><i data-lucide="lock"></i></div>
      <h4 style="font-size:1rem;font-weight:700;color:var(--slate-900);margin-bottom:.4rem">Đăng nhập để gửi đơn trực tuyến</h4>
      <p>Bạn cần đăng nhập hoặc tạo tài khoản thành viên để nộp đơn và theo dõi phản hồi từ Ban Điều Hành.</p>
      <div class="actions">
        <a href="/login?redirect=/gia-nhap"    class="btn btn-outline">Đăng nhập</a>
        <a href="/register?redirect=/gia-nhap" class="btn btn-gold">Tạo tài khoản</a>
      </div>
    </div>
  <?php endif; ?>
</div>
