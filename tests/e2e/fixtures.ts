import { test as base, expect, type Page } from '@playwright/test';
import { appendFileSync } from 'node:fs';

export { expect };

export interface Audit {
  stage: (name: string) => void;
  log: (type: string, detail: string) => void;
  issue: (type: string, detail: string) => void;
  capture: (label: string) => Promise<void>;
}

export const test = base.extend<{ audit: Audit }>({
  audit: [async ({ context, page }, use, info) => {
    const file = info.outputPath('audit.jsonl');
    const errors: string[] = [];
    let photographed = 0;
    let stage = 'start';

    function log(type: string, detail: string) {
      const entry = { time: new Date().toISOString(), project: info.project.name,
        stage, url: page.url(), type, detail };
      appendFileSync(file, JSON.stringify(entry) + '\n');
    }

    function issue(type: string, detail: string) {
      log(type, detail);
      const message = '[' + type + '] ' + page.url() + ' — ' + detail;
      errors.push(message);
      console.error(message);
    }

    async function capture(label: string) {
      if (photographed === errors.length || page.isClosed()) return;
      const name = errors.length + '-' + label.replace(/[^a-z0-9_-]/gi, '-').slice(0, 85);
      const path = info.outputPath(name + '.png');
      try {
        await page.screenshot({ path, fullPage: true, timeout: 10_000, animations: 'disabled' });
        await info.attach(name, { path, contentType: 'image/png' });
        photographed = errors.length;
      } catch (e) {
        log('screenshot-error', String(e));
      }
    }

    context.on('console', msg => {
      if (msg.type() === 'error') issue('console.error', msg.text() + ' ' + msg.location().url);
    });
    function listenForErrors(tab: Page) {
      tab.on('pageerror', error => issue('pageerror', error.stack || String(error)));
    }
    context.pages().forEach(listenForErrors);
    context.on('page', listenForErrors);
    context.on('response', res => {
      if (res.status() >= 400) issue('http', res.status() + ' ' + res.request().method() + ' ' + res.url());
    });
    context.on('requestfailed', req => {
      const reason = req.failure()?.errorText || '';
      if (reason === 'net::ERR_ABORTED') log('aborted', req.url());
      else issue('network', reason + ' ' + req.url());
    });

    log('start', info.title);
    await use({ log, issue, capture, stage: name => { stage = name; } });
    await capture('end');
    await info.attach('audit', { path: file, contentType: 'application/x-ndjson' });
    expect(errors, 'Xem audit.jsonl và ảnh đính kèm').toEqual([]);
  }, { auto: true }],
});

export async function inspect(page: Page, audit: Audit) {
  await page.evaluate(() => {
    for (const img of document.images) img.loading = 'eager';
  });
  await page.waitForFunction(() => Array.from(document.images).every(img => img.complete),
    undefined, { timeout: 15_000 }).catch(() => audit.issue('image', 'Ảnh tải quá 15 giây'));
  const state = await page.evaluate(async () => {
    await document.fonts.ready;
    const width = document.documentElement.scrollWidth;
    const viewport = window.innerWidth;
    const broken = Array.from(document.images).filter(img => !img.naturalWidth)
      .map(img => img.currentSrc || img.getAttribute('src') || img.outerHTML);
    const overflow = width > viewport ? Array.from(document.querySelectorAll('body *'))
      .filter(el => el.getBoundingClientRect().right > viewport)
      .slice(0, 6).map(el => el.tagName + '#' + el.id + '.' + el.getAttribute('class')) : [];
    const title = document.querySelector('h1')?.textContent || document.title;
    return { width, viewport, broken, overflow, title, blank: !document.body.innerText.trim() };
  });
  audit.log('layout', JSON.stringify(state));
  if (state.blank || /không tìm thấy trang|page not found|\b404\b/i.test(state.title))
    audit.issue('soft-404', state.title);
  if (state.width > state.viewport) audit.issue('overflow', JSON.stringify(state));
  for (const src of state.broken) audit.issue('broken-image', src);
}
