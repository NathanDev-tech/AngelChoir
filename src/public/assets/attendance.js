(() => {
  const root = document.querySelector('.rollcall');
  const rows = [...root.querySelectorAll('tbody tr')];
  const filters = root.querySelectorAll('[data-filter]');
  const search = document.getElementById('searchMember');
  const part = document.getElementById('filterPart');
  const selectAll = document.getElementById('selectAll');
  const bulk = document.getElementById('applyBulk');
  const undo = document.getElementById('undoAttendance');
  const save = document.getElementById('saveBtn');
  const history = [];
  let version = Number(root.dataset.version);
  let filter = '';
  let requestId;
  let dirty = [];

  function snapshot(row) {
    return { status: row.dataset.status, note: row.querySelector('.note-inp').value };
  }

  const saved = new Map(rows.map(row => [row, snapshot(row)]));
  function updateSelection() {
    const visible = rows.filter(row => !row.hidden);
    const selected = visible.filter(row => row.querySelector('.row-cb').checked);
    selectAll.checked = visible.length > 0 && selected.length === visible.length;
    selectAll.disabled = !visible.length;
    selectAll.indeterminate = selected.length > 0 && selected.length < visible.length;
    bulk.disabled = !selected.length;
    document.getElementById('selectedCount').textContent = selected.length
      ? selected.length + '/' + visible.length + ' đã chọn' : 'Chọn cả nhóm (' + visible.length + ')';
    document.getElementById('noMatches').hidden = visible.length > 0;
  }

  function refresh() {
    const counts = { unset: 0, present: 0, excused: 0, absent: 0 };
    const query = searchKey(search.value);
    dirty = [];
    for (const row of rows) {
      const state = snapshot(row);
      const original = saved.get(row);
      const changed = state.status !== original.status || state.note !== original.note;
      if (changed) dirty.push(row);
      row.classList.toggle('modified', changed);
      const status = state.status || 'unset';
      counts[status]++;
      row.hidden = (part.value && row.dataset.part !== part.value)
        || (filter && status !== filter) || !searchKey(row.dataset.name).includes(query);
      if (row.hidden) row.querySelector('.row-cb').checked = false;
    }
    for (const button of filters) {
      button.setAttribute('aria-pressed', String(button.dataset.filter === filter));
      button.querySelector('strong').textContent = counts[button.dataset.filter];
    }
    const done = rows.length - counts.unset;
    document.getElementById('progress').value = done;
    document.getElementById('progressText').textContent = done + '/' + rows.length + ' đã điểm danh';
    save.textContent = dirty.length ? 'Lưu (' + dirty.length + ')' : 'Đã lưu';
    save.disabled = !dirty.length;
    undo.disabled = !history.length;
    updateSelection();
  }

  function writeStatus(row, status) {
    row.dataset.status = status;
    for (const button of row.querySelectorAll('.seg-btn')) {
      button.setAttribute('aria-pressed', String(button.dataset.val === status));
    }
  }

  function mark(targets, status) {
    const changed = targets.filter(row => row.dataset.status !== status);
    if (!changed.length) return;
    history.push(changed.map(row => ({ row, ...snapshot(row) })));
    for (const row of changed) writeStatus(row, status);
    requestId = null;
    refresh();
  }

  for (const row of rows) {
    writeStatus(row, row.dataset.status);
    row.querySelector('.row-cb').addEventListener('change', updateSelection);
    row.querySelector('.seg-group').addEventListener('click', e => {
      const button = e.target.closest('.seg-btn');
      if (button) mark([row], button.dataset.val);
    });
    const note = row.querySelector('.note-inp');
    note.addEventListener('beforeinput', () => {
      const last = history.at(-1);
      if (!last || last[0].editing !== row) history.push([{ row, editing: row, ...snapshot(row) }]);
    });
    note.addEventListener('input', () => {
      requestId = null;
      refresh();
    });
  }

  undo.addEventListener('click', () => {
    for (const entry of history.pop()) {
      writeStatus(entry.row, entry.status);
      entry.row.querySelector('.note-inp').value = entry.note;
    }
    requestId = null;
    refresh();
  });
  for (const button of filters) {
    button.addEventListener('click', () => {
      filter = filter === button.dataset.filter ? '' : button.dataset.filter;
      refresh();
    });
  }
  search.addEventListener('input', refresh);
  part.addEventListener('change', refresh);
  function resetFilters() {
    filter = search.value = part.value = '';
    refresh();
  }
  document.getElementById('resetFilters').addEventListener('click', resetFilters);
  selectAll.addEventListener('change', () => {
    for (const row of rows) {
      if (!row.hidden) row.querySelector('.row-cb').checked = selectAll.checked;
    }
    updateSelection();
  });
  bulk.addEventListener('click', () => {
    const selected = rows.filter(row => !row.hidden && row.querySelector('.row-cb').checked);
    for (const row of selected) row.querySelector('.row-cb').checked = false;
    mark(selected, document.getElementById('bulkStatus').value);
    updateSelection();
  });

  window.addEventListener('beforeunload', e => {
    if (dirty.length) {
      e.preventDefault();
      e.returnValue = true;
    }
  });
  save.addEventListener('click', async () => {
    if (!dirty.length || root.inert) return;
    const invalid = dirty.find(row => !row.dataset.status);
    if (invalid) {
      resetFilters();
      invalid.querySelector('.seg-btn').focus();
      showToast('Chọn trạng thái cho ca viên đã ghi chú.', 'warning');
      return;
    }
    const changes = dirty.map(row => ({ member_id: row.dataset.id, ...snapshot(row) }));
    requestId ??= crypto.randomUUID();
    root.inert = true;
    save.textContent = 'Đang lưu…';
    try {
      const result = await adminFetch('/admin/attendance/' + root.dataset.event + '/save', {
        method: 'POST',
        body: JSON.stringify({ version, request_id: requestId, rows: changes }),
        signal: AbortSignal.timeout(25000)
      });
      if (!result.success) {
        showToast(result.message || 'Chưa lưu được điểm danh. Hãy thử lại.', 'error');
        return;
      }
      version = result.new_version;
      for (const row of dirty) saved.set(row, snapshot(row));
      history.length = 0;
      requestId = null;
      showToast('Đã lưu điểm danh cho ' + changes.length + ' ca viên.');
    } finally {
      root.inert = false;
      refresh();
    }
  });
  refresh();
})();
