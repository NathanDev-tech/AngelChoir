<style>
.inbox-wrap { max-width: 840px; margin: 0 auto; padding: 2.25rem 1.5rem 3.5rem; }
.inbox-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 1.5rem;
}
.inbox-header h1 {
  font-family: 'Playfair Display', serif;
  font-size: 1.85rem;
  font-weight: 700;
  color: var(--slate-900);
  display: flex;
  align-items: center;
  gap: .8rem;
}
.inbox-header h1 .hi {
  width: 46px; height: 46px;
  background: var(--gold-50);
  border: 1px solid var(--gold-200);
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  color: var(--gold-700);
}
.inbox-header h1 .hi svg { width: 22px; height: 22px; }
.inbox-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: 1.25rem;
  flex-wrap: wrap;
}
.ann-card {
  background: #fff;
  border: 1px solid var(--ivory-200);
  border-radius: var(--radius-lg);
  overflow: hidden;
  margin-bottom: .95rem;
  box-shadow: var(--shadow-sm);
  transition: box-shadow var(--dur), border-color var(--dur);
}
.ann-card:hover { box-shadow: var(--shadow-md); }
.ann-card.pinned { border-color: var(--gold-200); }
.ann-card.unread { border-left: 4px solid var(--navy-800); }
.ann-card-top { padding: 1.35rem 1.5rem 1.15rem; }
.ann-card-meta { display: flex; align-items: center; gap: .5rem; margin-bottom: .7rem; flex-wrap: wrap; }
.ann-card-meta time { font-size: .75rem; color: var(--slate-400); margin-left: auto; font-weight: 500; }
.ann-card-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.125rem;
  font-weight: 700;
  color: var(--slate-900);
  margin-bottom: .55rem;
  line-height: 1.35;
}
.ann-card-body {
  font-size: .9rem;
  color: var(--slate-600);
  line-height: 1.75;
  white-space: pre-wrap;
  word-break: break-word;
}
.ann-card-footer {
  padding: .75rem 1.5rem;
  border-top: 1px solid var(--slate-100);
  background: var(--ivory-50);
  display: flex;
  justify-content: flex-end;
}
</style>

<div class="inbox-wrap">
  <div class="inbox-header">
    <h1>
      <div class="hi"><i data-lucide="bell"></i></div>
      Thông báo ca đoàn
      <?php if (($unread_count ?? 0) > 0): ?>
        <span class="badge badge-red" id="inboxUnreadPill"><?= $unread_count ?> chưa đọc</span>
      <?php endif; ?>
    </h1>
    <?php if (!empty($session_user['user_id']) && ($unread_count ?? 0) > 0): ?>
      <button type="button" class="btn btn-outline btn-sm" id="markAllBtn" onclick="markAllRead()">
        <i data-lucide="check-check"></i> Đánh dấu đã đọc tất cả
      </button>
    <?php endif; ?>
  </div>

  <?php if (!empty($items)): ?>
    <div class="inbox-toolbar">
      <div class="pill-tabs" role="tablist" aria-label="Lọc thông báo">
        <button type="button" class="pill-tab active" data-filter="all">Tất cả</button>
        <?php if (!empty($session_user['user_id'])): ?>
          <button type="button" class="pill-tab" data-filter="unread">Chưa đọc</button>
        <?php endif; ?>
        <button type="button" class="pill-tab" data-filter="pinned">Đã ghim</button>
      </div>
      <span class="text-xs text-muted"><?= count($items) ?> thông báo hiển thị</span>
    </div>
  <?php endif; ?>

  <?php if (empty($items)): ?>
    <div class="empty-state">
      <div class="empty-icon"><i data-lucide="bell-off"></i></div>
      <h4>Chưa có thông báo nào</h4>
      <p>Ban Điều Hành chưa gửi thông báo nào. Hãy quay lại sau nhé.</p>
    </div>
  <?php else: ?>
    <div id="annList">
      <?php foreach ($items as $ann):
        $isUnread = !empty($session_user['user_id']) && empty($ann['is_read']);
        $isPinned = !empty($ann['pinned']);
      ?>
        <article class="ann-card <?= $isUnread ? 'unread' : '' ?> <?= $isPinned ? 'pinned' : '' ?>"
                 id="ann-<?= $ann['id'] ?>"
                 data-unread="<?= $isUnread ? '1' : '0' ?>"
                 data-pinned="<?= $isPinned ? '1' : '0' ?>">
          <div class="ann-card-top">
            <div class="ann-card-meta">
              <?php if ($isPinned): ?>
                <span class="badge badge-gold"><i data-lucide="pin"></i> Ghim</span>
              <?php endif; ?>
              <?php if ($isUnread): ?>
                <span class="badge badge-blue unread-badge">Mới</span>
              <?php endif; ?>
              <?php if ($ann['edited_at']): ?>
                <span class="badge badge-gray">Đã chỉnh sửa</span>
              <?php endif; ?>
              <time><?= date('d/m/Y · H:i', strtotime($ann['published_at'])) ?></time>
            </div>
            <div class="ann-card-title"><?= htmlspecialchars($ann['title']) ?></div>
            <div class="ann-card-body"><?= htmlspecialchars($ann['body']) ?></div>
          </div>
          <?php if ($isUnread): ?>
            <div class="ann-card-footer">
              <button type="button" class="btn btn-outline btn-xs" onclick="markRead('<?= $ann['id'] ?>', this)">
                <i data-lucide="check"></i> Đánh dấu đã đọc
              </button>
            </div>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if ($paging['pages'] > 1): ?>
      <div class="pagination" style="margin-top:1.75rem;justify-content:center">
        <?php for ($p = 1; $p <= $paging['pages']; $p++): ?>
          <a href="?page=<?= $p ?>" class="page-btn <?= $p === $paging['page'] ? 'active' : '' ?>"><?= $p ?></a>
        <?php endfor; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>

<script>
document.querySelectorAll('.inbox-toolbar .pill-tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.inbox-toolbar .pill-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    const mode = tab.dataset.filter;
    document.querySelectorAll('#annList .ann-card').forEach(card => {
      if (mode === 'unread') card.style.display = card.dataset.unread === '1' ? '' : 'none';
      else if (mode === 'pinned') card.style.display = card.dataset.pinned === '1' ? '' : 'none';
      else card.style.display = '';
    });
  });
});

function decrementUnreadCount() {
  [document.getElementById('navUnreadBadge'), document.getElementById('inboxUnreadPill')].forEach(el => {
    if (!el) return;
    const current = parseInt(el.textContent, 10) || 0;
    const next = Math.max(0, current - 1);
    if (next === 0) {
      el.remove();
      document.getElementById('markAllBtn')?.remove();
    } else {
      el.textContent = el.id === 'inboxUnreadPill' ? next + ' chưa đọc' : String(next);
    }
  });
}

async function markRead(id, btn) {
  if (btn) btn.disabled = true;
  const r = await fetch('/hop-thu/' + id + '/doc', { method: 'POST' });
  const data = await r.json();
  if (data.success) {
    const el = document.getElementById('ann-' + id);
    if (el) {
      el.classList.remove('unread');
      el.dataset.unread = '0';
      el.querySelector('.unread-badge')?.remove();
      el.querySelector('.ann-card-footer')?.remove();
      decrementUnreadCount();
    }
  } else if (btn) {
    btn.disabled = false;
  }
}

async function markAllRead() {
  const btn = document.getElementById('markAllBtn');
  if (btn) btn.disabled = true;
  const r = await fetch('/hop-thu/doc-tat', { method: 'POST' });
  if ((await r.json()).success) location.reload();
  else if (btn) btn.disabled = false;
}
</script>
