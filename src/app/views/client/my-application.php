<style>
.myapp-wrap { max-width: 760px; margin: 0 auto; padding: 2.25rem 1.5rem 3.5rem; }
.myapp-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 1.75rem;
}
.myapp-header h1 {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: 2.05rem;
  font-weight: 700;
  color: var(--navy-900);
  display: flex;
  align-items: center;
  gap: .8rem;
}
.myapp-header h1 .hi {
  width: 46px; height: 46px;
  background: var(--navy-50);
  border: 1px solid var(--navy-100);
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  color: var(--navy-900);
}
.myapp-header h1 .hi svg { width: 22px; height: 22px; }

.app-card {
  background: #fff;
  border: 1px solid var(--ivory-200);
  border-radius: var(--radius-lg);
  overflow: hidden;
  margin-bottom: 1.15rem;
  box-shadow: var(--shadow-sm);
}
.app-card-top {
  padding: 1.25rem 1.5rem;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 1rem;
  flex-wrap: wrap;
}
.app-card-info h3 { font-size: 1.05rem; font-weight: 700; color: var(--slate-900); margin-bottom: .35rem; }
.app-card-info .meta { font-size: .8rem; color: var(--slate-500); display: flex; gap: .9rem; align-items: center; flex-wrap: wrap; }
.app-card-info .meta span { display: inline-flex; align-items: center; gap: .3rem; }
.app-card-info .meta svg { width: 13px; height: 13px; color: var(--slate-400); }

/* Status stepper */
.app-stepper {
  display: flex;
  align-items: center;
  gap: .5rem;
  padding: .85rem 1.5rem;
  background: var(--ivory-50);
  border-top: 1px solid var(--slate-100);
  font-size: .78rem;
  color: var(--slate-500);
  flex-wrap: wrap;
}
.step-dot {
  display: inline-flex;
  align-items: center;
  gap: .35rem;
  font-weight: 600;
}
.step-dot.done { color: #16A34A; }
.step-dot.active { color: var(--gold-700); }
.step-dot.rejected { color: var(--danger-600); }
.step-line { flex: 1; min-width: 24px; height: 1px; background: var(--slate-200); }

.app-card-motivation {
  padding: 1rem 1.5rem;
  border-top: 1px solid var(--slate-100);
  font-size: .875rem;
  color: var(--slate-600);
  line-height: 1.7;
  white-space: pre-wrap;
}
.interview-notes {
  padding: 1rem 1.5rem;
  border-top: 1px solid var(--gold-200);
  background: var(--gold-50);
}
.interview-notes .label {
  font-size: .72rem;
  font-weight: 700;
  color: var(--gold-700);
  text-transform: uppercase;
  letter-spacing: .06em;
  margin-bottom: .4rem;
  display: flex;
  align-items: center;
  gap: .35rem;
}
.interview-notes .label svg { width: 13px; height: 13px; }
.interview-notes p { font-size: .875rem; color: var(--slate-800); line-height: 1.6; }
.app-card-actions {
  padding: .9rem 1.5rem;
  border-top: 1px solid var(--slate-100);
  background: var(--ivory-50);
  display: flex;
  gap: .5rem;
  justify-content: flex-end;
}
</style>

<div class="myapp-wrap">
  <div class="myapp-header">
    <h1>
      <div class="hi"><i data-lucide="clipboard-list"></i></div>
      Đơn của tôi
    </h1>
    <a href="/gia-nhap" class="btn btn-gold btn-sm"><i data-lucide="plus"></i> Nộp đơn mới</a>
  </div>

  <?php if (!empty($_GET['withdrawn'])): ?>
    <div class="alert alert-success"><i data-lucide="check-circle-2"></i> Đã rút đơn gia nhập thành công.</div>
  <?php endif; ?>
  <?php if (!empty($_GET['error'])): ?>
    <div class="alert alert-danger"><i data-lucide="alert-circle"></i> <?= htmlspecialchars($_GET['error']) ?></div>
  <?php endif; ?>
  <?php if (!empty($info)): ?>
    <div class="alert alert-info">
      <i data-lucide="info"></i>
      <?= $info === 'existing'
          ? 'Bạn hiện đang có một đơn chờ xét duyệt. Vui lòng theo dõi trạng thái hoặc rút đơn cũ trước khi nộp đơn mới.'
          : htmlspecialchars($info) ?>
    </div>
  <?php endif; ?>

  <?php if (empty($items)): ?>
    <div class="empty-state">
      <div class="empty-icon"><i data-lucide="file-x"></i></div>
      <h4>Chưa có đơn gia nhập nào</h4>
      <p>Bạn chưa nộp đơn tham gia Ca Đoàn Thiên Thần.</p>
      <a href="/gia-nhap" class="btn btn-gold btn-sm" style="margin-top:1rem"><i data-lucide="file-text"></i> Nộp đơn ngay</a>
    </div>
  <?php else: ?>
    <?php
    $badges = ['pending'=>'badge-yellow','approved'=>'badge-green','rejected'=>'badge-red','withdrawn'=>'badge-gray'];
    $labels = ['pending'=>'Đang chờ duyệt','approved'=>'Đã duyệt','rejected'=>'Từ chối','withdrawn'=>'Đã rút'];
    foreach ($items as $app):
      $st = $app['status'];
    ?>
      <div class="app-card">
        <div class="app-card-top">
          <div class="app-card-info">
            <h3><?= htmlspecialchars($app['name']) ?></h3>
            <div class="meta">
              <span><i data-lucide="phone"></i> <?= htmlspecialchars($app['phone']) ?></span>
              <span><i data-lucide="calendar"></i> Nộp ngày <?= date('d/m/Y · H:i', strtotime($app['created_at'])) ?></span>
            </div>
          </div>
          <span class="badge <?= $badges[$st] ?? 'badge-gray' ?>" style="padding:.35rem .8rem">
            <?= $labels[$st] ?? $st ?>
          </span>
        </div>

        <div class="app-stepper">
          <span class="step-dot done"><i data-lucide="check-circle-2" style="width:14px;height:14px"></i> Đã gửi đơn</span>
          <span class="step-line"></span>
          <span class="step-dot <?= $st==='pending'?'active':($st==='withdrawn'?'':'done') ?>">
            <i data-lucide="<?= $st==='pending'?'clock':'check-circle-2' ?>" style="width:14px;height:14px"></i> Ban Điều Hành xem xét
          </span>
          <span class="step-line"></span>
          <span class="step-dot <?= $st==='approved'?'done':($st==='rejected'?'rejected':'') ?>">
            <i data-lucide="<?= $st==='approved'?'award':($st==='rejected'?'x-circle':'circle') ?>" style="width:14px;height:14px"></i>
            <?= $st==='approved'?'Chính thức gia nhập':($st==='rejected'?'Chưa phù hợp':($st==='withdrawn'?'Đã rút đơn':'Chờ kết quả')) ?>
          </span>
        </div>

        <div class="app-card-motivation"><?= htmlspecialchars($app['motivation']) ?></div>

        <?php if ($app['interview_notes']): ?>
          <div class="interview-notes">
            <div class="label"><i data-lucide="message-square"></i> Phản hồi từ Ban Điều Hành</div>
            <p><?= nl2br(htmlspecialchars($app['interview_notes'])) ?></p>
          </div>
        <?php endif; ?>

        <?php if ($st === 'pending'): ?>
          <div class="app-card-actions">
            <form method="POST" action="/don-cua-toi/rut" onsubmit="return confirm('Bạn chắc chắn muốn rút đơn gia nhập này?')">
              <input type="hidden" name="id" value="<?= $app['id'] ?>"/>
              <button type="submit" class="btn btn-danger btn-sm"><i data-lucide="x-circle"></i> Rút đơn</button>
            </form>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
