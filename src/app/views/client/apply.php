<div class="apply-wrap">
  <h1>Đăng ký gia nhập</h1>
  <p>Ca đoàn tập hát tại nhà thờ Bắc Hòa vào <?= WeeklySchedule::summary('rehearsal') ?>.</p>
  <ol>
    <li>Gửi họ tên, số điện thoại và vài dòng về lý do bạn muốn tham gia.</li>
    <li>Ban Điều Hành sẽ liên hệ để hẹn bạn đến gặp và thử giọng.</li>
    <li>Bạn sẽ cùng ca đoàn chọn bè phù hợp và bắt đầu tập hát.</li>
  </ol>
  <a class="voices-link" href="/gioi-thieu#bon-be">Nghe thử bốn bè Soprano, Alto, Tenor và Bass</a>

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
          <div class="icon-wrap"><i data-lucide="file-text"></i></div>
          Phiếu đăng ký gia nhập
        </div>
      </div>
      <div class="card-body">
        <form method="POST">
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="applyName">Họ và tên <span class="required">*</span></label>
              <div class="input-group">
                <div class="input-icon"><i data-lucide="user"></i></div>
                <input class="form-control" id="applyName" name="name" autocomplete="name" required maxlength="160"
                       value="<?= htmlspecialchars($_POST['name'] ?? $default_name ?? '') ?>"
                       placeholder="Nguyễn Văn An"/>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label" for="applyPhone">Số điện thoại <span class="required">*</span></label>
              <div class="input-group">
                <div class="input-icon"><i data-lucide="phone"></i></div>
                <input class="form-control" type="tel" id="applyPhone" name="phone" autocomplete="tel" required maxlength="40"
                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                       placeholder="0901 234 567"/>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="motivation">Nguyện vọng &amp; kinh nghiệm âm nhạc <span class="required">*</span></label>
            <textarea class="form-control" id="motivation" name="motivation" required maxlength="5000" style="min-height:140px"
                      placeholder="Chia sẻ đôi nét về bản thân, lý do muốn gia nhập ca đoàn, từng sinh hoạt ca đoàn hoặc biết nhạc lý/nhạc cụ (nếu có)…"><?= htmlspecialchars($_POST['motivation'] ?? '') ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-full btn-lg">
            <i data-lucide="send"></i> Gửi đơn gia nhập
          </button>
        </form>
      </div>
    </div>
    <?php endif; ?>
    <p style="text-align:center;margin-top:1.15rem;font-size: .875rem;color:var(--slate-500)">
      <a href="/don-cua-toi" style="color:var(--navy-800);font-weight:600">Xem lịch sử đơn của tôi →</a>
    </p>
  <?php else: ?>
    <div class="apply-auth-box">
      <h4 style="font-size:1rem;font-weight:700;color:var(--slate-900);margin-bottom:.4rem">Đăng nhập để gửi đơn trực tuyến</h4>
      <p>Bạn cần đăng nhập hoặc tạo tài khoản thành viên để nộp đơn và theo dõi phản hồi từ Ban Điều Hành.</p>
      <div class="actions">
        <a href="/login?redirect=/gia-nhap"    class="btn btn-outline">Đăng nhập</a>
        <a href="/register?redirect=/gia-nhap" class="btn btn-primary">Tạo tài khoản</a>
      </div>
    </div>
  <?php endif; ?>
</div>
