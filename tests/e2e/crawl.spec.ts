import { test, inspect, type Audit } from './fixtures';
import type { Page } from '@playwright/test';

// Discover controls in the rendered DOM, including fields outside a form.
// Probe native constraints without submitting anything or triggering onchange.
async function checkControls(page: Page, audit: Audit) {
  const results = await page.evaluate(() => {
    const fields = document.querySelectorAll<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>(
      'input, textarea, select',
    );
    const results = [];
    for (const field of fields) {
      if (!field.willValidate || !field.getClientRects().length ||
          ['submit', 'button', 'reset', 'image', 'hidden', 'file'].includes(field.type)) continue;
      const original = field.value;
      const toggle = field instanceof HTMLInputElement && ['radio', 'checkbox'].includes(field.type);
      const checked = toggle && field.checked;
      try {
        if (toggle) field.checked = false;
        else field.value = '';
        const acceptsEmpty = field.validity.valid;
        if (!toggle) field.value = 'invalid-@@-99';
        results.push({
          field: field.id || field.name || field.type, type: field.type,
          form: field.form?.id || field.form?.method || 'standalone',
          required: field.required, acceptsEmpty,
          acceptsMalformed: toggle ? null : !!field.value && field.validity.valid,
        });
      } finally {
        if (toggle) field.checked = checked;
        else field.value = original;
      }
    }
    return results;
  });
  for (const result of results) {
    audit.log('control', JSON.stringify(result));
    if (result.required && result.acceptsEmpty && result.type !== 'radio')
      audit.issue('validation', result.field + ' bắt buộc nhưng chấp nhận trống');
    if (result.acceptsMalformed && ['email', 'url', 'month', 'date', 'number'].includes(result.type))
      audit.issue('validation', result.field + ' chấp nhận định dạng sai');
  }
}

test('Quét liên kết nội bộ, tải lại và kiểm tra giao diện', async ({ page, baseURL, audit }, info) => {
  // Each navigation has its own timeout. Crawling many URLs needs a larger total budget.
  info.setTimeout(30 * 60_000);
  const origin = new URL(baseURL!).origin;
  const queue = new Set<string>();
  const anchors = new Map<string, Set<string>>();
  const skipped = new Set<string>();
  const now = new Date();
  const vn = new Intl.DateTimeFormat('en-CA', {
    timeZone: 'Asia/Ho_Chi_Minh', year: 'numeric', month: '2-digit', day: '2-digit',
  }).format(now);
  const months = new Set([-1, 0, 1].map(offset => {
    const date = new Date(vn.slice(0, 7) + '-01T00:00:00Z');
    date.setUTCMonth(date.getUTCMonth() + offset);
    return date.toISOString().slice(0, 7);
  }));

  function discover(href: string) {
    const url = new URL(href, origin);
    if (url.origin !== origin) return;
    const month = url.searchParams.get('month');
    if (/\/(logout|rut|doc-tat|doc)\/?$/.test(url.pathname) ||
        (url.pathname === '/lich' && month && !months.has(month))) {
      if (!skipped.has(href)) audit.log('excluded', href);
      skipped.add(href);
      return;
    }
    url.searchParams.sort();
    const key = url.pathname + url.search;
    if (url.hash) {
      if (!anchors.has(key)) anchors.set(key, new Set());
      anchors.get(key)!.add(decodeURIComponent(url.hash.slice(1)));
    }
    if (!queue.has(key)) audit.log('discovered', key);
    queue.add(key);
  }

  ['/', '/gioi-thieu', '/lich', '/hop-thu', '/gia-nhap', '/login', '/register',
    '/admin/login', '/verify-otp', '/chuyen-can', '/don-cua-toi'].forEach(discover);
  const ids = new Map<string, string[]>();
  let count = 0;
  for (const route of queue) {
    if (++count > 150) {
      audit.issue('limit', 'Vượt 150 URL, chưa quét hết hàng đợi');
      break;
    }
    for (const phase of ['open', 'reload']) {
      const label = phase + '-' + route;
      audit.stage(label);
      await test.step(label, async () => {
        try {
          const response = phase === 'open' ? await page.goto(route) : await page.reload();
          audit.log(phase, route + ' → ' + response?.status() + ' ' + page.url());
          if (!response) audit.issue('navigation', label + ' thiếu phản hồi');
          if (new URL(page.url()).origin !== origin) {
            audit.issue('redirect', route + ' chuyển ra ngoài website');
            return;
          }
          const links = await page.locator('a[href]:not([download]), area[href]')
            .evaluateAll(nodes => nodes.map(node => (node as HTMLAnchorElement).href));
          links.forEach(discover);
          ids.set(route, await page.locator('[id],a[name]').evaluateAll(nodes =>
            nodes.map(n => n.id || n.getAttribute('name') || '')));
          await inspect(page, audit);
          if (phase === 'reload') await checkControls(page, audit);
        } catch (error) {
          audit.issue('navigation', label + ' ' + String(error));
        } finally {
          await audit.capture(label);
        }
      });
      if (phase === 'open' && page.url() === 'about:blank') break;
    }
  }
  for (const [route, names] of anchors) {
    const missing = [...names].filter(name => !ids.get(route)?.includes(name));
    if (!missing.length) continue;
    await page.goto(route);
    audit.issue('anchor', route + ' thiếu #' + missing.join(', #'));
    await audit.capture('anchor-' + route);
  }
  audit.log('summary', JSON.stringify({ routes: ids.size, excluded: [...skipped] }));
});
