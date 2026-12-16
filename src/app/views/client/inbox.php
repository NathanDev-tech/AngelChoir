<style>
.inbox-wrap [hidden] { display: none; }
.inbox-wrap { max-width: 880px; margin: 0 auto; padding: 2.25rem 1.5rem 3.5rem; }
.inbox-header {
  display: flex; align-items: center; justify-content: space-between;
  gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem;
}
.inbox-header h1 {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: 2.1rem; font-weight: 700; color: var(--navy-900);
  display: flex; align-items: center; gap: .75rem;
}
.inbox-header h1 .hi {
  width: 44px; height: 44px; border-radius: 11px;
  background: var(--gold-50); border: 1px solid var(--gold-200);
  display: flex; align-items: center; justify-content: center; color: var(--gold-700);
}
.inbox-header h1 .hi svg { width: 21px; height: 21px; }
.inbox-toolbar {
  display: flex; align-items: center; justify-content: space-between;
  gap: 1rem; margin-bottom: 1.25rem; flex-wrap: wrap;
}
.ann-card {
  background: #fff; border: 1px solid var(--ivory-200);
  border-radius: var(--radius-lg); overflow: hidden; margin-bottom: .9rem;
  box-shadow: var(--shadow-xs); transition: box-shadow var(--dur-fast), border-color var(--dur-fast);
}
.ann-card:hover { box-shadow: var(--shadow); border-color: var(--gold-200); }
.ann-card.pinned { border-color: var(--gold-200); }
.ann-card.unread { border-left: 4px solid var(--navy-900); }
.ann-card-top { padding: 1.3rem 1.5rem; cursor: pointer; }
.ann-card-meta { display: flex; align-items: center; gap: .45rem; margin-bottom: .6rem; flex-wrap: wrap; }
.ann-card-meta time { font-size: .76rem; color: var(--text-soft); margin-left: auto; }
.ann-card-title {
  font-family: 'Cormorant Garamond', Georgia, serif;
  font-size: 1.3rem; font-weight: 700; color: var(--navy-900); margin-bottom: .45rem; line-height: 1.3;
}
.ann-card-body {
  font-size: .9rem; color: var(--text-muted); line-height: 1.65;
  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.ann-card-footer {
  padding: .75rem 1.5rem; border-top: 1px solid var(--ivory-200);
  background: var(--ivory-50); display: flex; justify-content: space-between; align-items: center; gap: .75rem; flex-wrap: wrap;
}

@media (max-width: 640px) {
  .inbox-wrap { padding: 1.5rem 1rem 3rem; }
  .ann-card-top { padding: 1.1rem 1.15rem; }
  .ann-card-footer { padding: .7rem 1.15rem; }
}
</style>

<div class="inbox-wrap">
  <div class="inbox-header">
    <h1>
      <div class="hi"><i data-lucide="bell"></i></div>
      Bảng tin &amp; Thông báo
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
      <div class="pill-tabs" role="group" aria-label="Lọc thông báo">
        <button type="button" class="pill-tab active" data-filter="all">Tất cả</button>
        <?php if (!empty($session_user['user_id'])): ?>
          <button type="button" class="pill-tab" data-filter="unread">Chưa đọc</button>
        <?php endif; ?>
        <button type="button" class="pill-tab" data-filter="pinned">Đã ghim</button>
      </div>
      <span id="resultCount" role="status" class="text-sm text-muted"></span>
      <input type="search" class="form-control" id="inboxSearch" placeholder="Tìm tiêu đề hoặc nội dung trên trang này…" aria-label="Tìm thông báo trên trang này"/>
    </div>
    <div id="noResults" class="empty-state" hidden>
      <h4>Không tìm thấy thông báo phù hợp</h4>
      <button class="btn btn-outline btn-sm mt-3" type="button" id="clearFilter">Xóa bộ lọc</button>
    </div>
  <?php endif; ?>

  <?php if (empty($db_connected)): ?>
    <p class="alert alert-warning" role="status">Chưa tải được đầy đủ thông báo. <a href="">Thử lại</a></p>
  <?php endif; ?>
  <?php if (empty($items) && !empty($db_connected)): ?>
    <div class="empty-state">
      <div class="empty-icon"><i data-lucide="bell-off"></i></div>
      <h4>Chưa có thông báo nào</h4>
      <p>Ban Điều Hành chưa đăng thông báo mới. Vui lòng quay lại sau.</p>
    </div>
  <?php elseif (!empty($items)): ?>
    <div id="annList">
      <?php foreach ($items as $ann):
        $isUnread = !empty($session_user['user_id']) && empty($ann['is_read']);
        $isPinned = !empty($ann['pinned']);
        $payload  = htmlspecialchars(json_encode([
          'id'     => $ann['id'],
          'title'  => $ann['title'],
          'body'   => $ann['body'],
          'date'   => date('d/m/Y · H:i', strtotime($ann['published_at'])),
          'pinned' => $isPinned,
          'unread' => $isUnread,
        ], JSON_UNESCAPED_UNICODE), ENT_QUOTES);
      ?>
        <article class="ann-card <?= $isUnread ? 'unread' : '' ?> <?= $isPinned ? 'pinned' : '' ?>"
                 id="ann-<?= $ann['id'] ?>"
                 data-unread="<?= $isUnread ? '1' : '0' ?>"
                 data-pinned="<?= $isPinned ? '1' : '0' ?>">
          <div class="ann-card-top" onclick='openAnnDetail(<?= $payload ?>)'>
            <div class="ann-card-meta">
              <?php if ($isPinned): ?><span class="badge badge-gold"><i data-lucide="pin"></i> Ghim</span><?php endif; ?>
              <?php if ($isUnread): ?><span class="badge badge-blue unread-badge">Chưa đọc</span><?php endif; ?>
              <?php if ($ann['edited_at']): ?><span class="badge badge-gray">Đã sửa</span><?php endif; ?>
              <time><?= date('d/m/Y · H:i', strtotime($ann['published_at'])) ?></time>
            </div>
            <div class="ann-card-title"><?= htmlspecialchars($ann['title']) ?></div>
            <div class="ann-card-body"><?= htmlspecialchars($ann['body']) ?></div>
          </div>
          <div class="ann-card-footer">
            <button type="button" class="btn btn-outline btn-xs" onclick='openAnnDetail(<?= $payload ?>)'>
              <i data-lucide="eye"></i> Xem chi tiết
            </button>
            <?php if ($isUnread): ?>
              <button type="button" class="btn btn-primary btn-xs mark-read-btn" onclick="markRead('<?= $ann['id'] ?>', this)">
                <i data-lucide="check"></i> Đánh dấu đã đọc
              </button>
            <?php endif; ?>
          </div>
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

<!-- Detail Modal -->
<dialog id="annModal" class="modal-overlay" aria-labelledby="amTitle" onclick="if(event.target===this)closeAnnDetail()">
  <div class="modal-box" style="max-width:600px">
    <div class="modal-header">
      <div class="modal-title" id="amTitle">Thông báo</div>
      <button type="button" class="modal-close" onclick="closeAnnDetail()" aria-label="Đóng"><i data-lucide="x" style="width:16px;height:16px"></i></button>
    </div>
    <div class="modal-body" id="amBody"></div>
    <div class="modal-footer">
      <button type="button" class="btn btn-primary btn-sm" onclick="closeAnnDetail()">Đóng</button>
    </div>
  </div>
</dialog>

<script>
const IS_LOGGED_IN = <?= !empty($session_user['user_id']) ? 'true' : 'false' ?>;

const inboxSearch = document.getElementById('inboxSearch');
const tabs = document.querySelectorAll('.inbox-toolbar .pill-tab');
let filter = 'all';

function filterInbox() {
  if (!inboxSearch) return;
  const query = searchKey(inboxSearch.value);
  let count = 0;
  for (const tab of tabs) {
    const selected = filter === tab.dataset.filter;
    tab.classList.toggle('active', selected);
    tab.setAttribute('aria-pressed', String(selected));
  }
  for (const card of document.querySelectorAll('#annList .ann-card')) {
    const title = card.querySelector('.ann-card-title').textContent;
    const body = card.querySelector('.ann-card-body').textContent;
    const matches = filter === 'all' || card.dataset[filter] === '1';
    card.hidden = !matches || !searchKey(title + ' ' + body).includes(query);
    if (!card.hidden) count++;
  }
  document.getElementById('resultCount').textContent = count + ' thông báo';
  document.getElementById('noResults').hidden = count > 0;
}
for (const tab of tabs) {
  tab.addEventListener('click', () => {
    filter = tab.dataset.filter;
    filterInbox();
  });
}
inboxSearch?.addEventListener('input', filterInbox);
document.getElementById('clearFilter')?.addEventListener('click', () => {
  inboxSearch.value = '';
  filter = 'all';
  filterInbox();
  inboxSearch.focus();
});
filterInbox();

function esc(s) {
  return String(s).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
}

function openAnnDetail(ann) {
  document.getElementById('amTitle').textContent = ann.title;
  document.getElementById('amBody').innerHTML = `
    <div style="display:flex;gap:.5rem;align-items:center;margin-bottom:1rem">
      ${ann.pinned ? '<span class="badge badge-gold">Ghim</span>' : ''}
      <span class="text-xs text-muted">${esc(ann.date)}</span>
    </div>
    <div style="font-size:.94rem;color:var(--text-dark);line-height:1.8;white-space:pre-wrap">${esc(ann.body)}</div>`;
  document.getElementById('annModal').showModal();
  if (IS_LOGGED_IN && ann.unread) {
    const card = document.getElementById('ann-' + ann.id);
    if (card && card.dataset.unread === '1') markRead(ann.id, card.querySelector('.mark-read-btn'));
  }
}
function closeAnnDetail() { document.getElementById('annModal').close(); }

function decrementUnreadCount() {
  [...document.querySelectorAll('.nav-badge'), document.getElementById('inboxUnreadPill')].forEach(el => {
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
  try {
    const r = await fetch('/hop-thu/' + id + '/doc', { method: 'POST' });
    const data = await r.json();
    if (data.success) {
      const el = document.getElementById('ann-' + id);
      if (el && el.dataset.unread === '1') {
        el.classList.remove('unread');
        el.dataset.unread = '0';
        el.querySelector('.unread-badge')?.remove();
        btn?.remove();
        decrementUnreadCount();
        filterInbox();
      }
    } else if (btn) {
      btn.disabled = false;
    }
  } catch { if (btn) btn.disabled = false; }
}

async function markAllRead() {
  const btn = document.getElementById('markAllBtn');
  if (btn) btn.disabled = true;
  try {
    const r = await fetch('/hop-thu/doc-tat', { method: 'POST' });
    if ((await r.json()).success) {
      location.reload();
      return;
    }
  } catch {
    // Keep the button available for retry after a connection failure.
  }
  btn.disabled = false;
  btn.textContent = 'Thử lại đánh dấu tất cả';
}
</script>
