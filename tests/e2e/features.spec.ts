import { readFile } from 'node:fs/promises';
import { test, expect, inspect } from './fixtures';

test('Trang chủ, menu và bốn bè hát', async ({ page }, info) => {
  await page.goto('/');
  await expect(page.locator('#choir-title')).toHaveText(/Ca Đoàn\s*Thiên Thần/);
  await expect(page.locator('.hero img')).toBeVisible();
  expect(await page.evaluate(() => document.documentElement.scrollHeight - innerHeight)).toBeLessThanOrEqual(1);
  if (info.project.name === 'mobile') {
    const menu = page.locator('#mobileMenuBtn');
    await menu.click();
    await expect(page.locator('#mobileDrawer')).toBeVisible();
    await page.keyboard.press('Escape');
    await expect(page.locator('#mobileDrawer')).toBeHidden();
    await menu.click();
  }
  await page.locator('.nav-link[href$="#bon-be"]:visible').click();
  await expect(page).toHaveURL(/\/gioi-thieu#bon-be$/);
  // harmony.js is deferred. The URL can change before handlers are bound.
  await page.waitForLoadState('load');
  for (const part of ['all', 'soprano', 'alto', 'tenor', 'bass']) {
    const play = page.locator('[data-voice="' + part + '"]');
    await play.click();
    await expect(play).toHaveAttribute('aria-pressed', 'true');
    await expect(page.locator('[data-voice][aria-pressed=true]')).toHaveCount(1);
    await expect(page.locator('.audio-message')).toBeEmpty();
  }
  await page.locator('[data-voice=bass]').click();
  await expect(page.locator('[data-voice][aria-pressed=true]')).toHaveCount(0);
});

test('Lịch, giờ trùng, phiếu hát, tải iCalendar và chuyển tháng', async ({ page, audit }) => {
  await page.goto('/lich');
  await expect(page.locator('.weekly-summary')).toContainText('17:30');
  await expect(page.locator('.weekly-summary')).toContainText('19:30');
  const times = await page.locator('.event-card time').evaluateAll(nodes =>
    nodes.map(n => Math.floor(Date.parse(n.getAttribute('datetime')!) / 60000)));
  expect(times.length, 'Không có lịch sắp tới').toBeGreaterThan(0);
  expect(new Set(times).size, 'Trùng phút bắt đầu').toBe(times.length);
  await page.locator('.weekly-summary a[href*="liturgy"]').click();
  await expect(page.locator('.is-rehearsal')).toHaveCount(0);
  const first = page.locator('.event-card.is-liturgy').first();
  const title = await first.locator('h3').innerText();
  const date = await first.locator('time').getAttribute('datetime');
  await first.locator('button').click();
  await expect(page.locator('#smTitle')).toHaveText(title);
  await expect(page.locator('#smBody')).toContainText('Phiếu bài hát phụng vụ');
  await inspect(page, audit);
  const download = page.waitForEvent('download');
  await page.locator('#saveEvent').click();
  const file = await download;
  expect(file.suggestedFilename()).toMatch(/\.ics$/);
  const ics = (await readFile(await file.path(), 'utf8')).replace(/\r\n /g, '');
  const utc = new Date(date!).toISOString().replace(/[-:]/g, '').replace('.000Z', 'Z');
  expect(ics).toContain('DTSTART:' + utc);
  expect(ics).toContain('END:VCALENDAR');
  await page.keyboard.press('Escape');
  await expect(page.locator('#schedModal')).toBeHidden();
  await page.locator('.view-btn[href*="calendar"]').click();
  const month = page.locator('[name=month]');
  const current = await month.inputValue();
  await page.getByLabel('Tháng sau', { exact: true }).click();
  await expect(month).not.toHaveValue(current);
  await expect(page).toHaveURL(/kind=liturgy/);
  await page.locator('.cal-ev-chip').first().click();
  await expect(page.locator('#schedModal')).toBeVisible();
  await page.keyboard.press('Escape');
  await page.getByLabel('Tháng trước', { exact: true }).click();
  await expect(month).toHaveValue(current);
});

test('Hộp thư, tìm kiếm và lọc thông báo', async ({ page, audit }) => {
  await page.goto('/hop-thu');
  const cards = page.locator('.ann-card');
  if (!await cards.count()) {
    await expect(page.getByText('Chưa có thông báo nào', { exact: true })).toBeVisible();
    audit.log('empty', 'Không có thông báo để thử tìm kiếm');
    return;
  }
  const search = page.locator('#inboxSearch');
  const total = await cards.count();
  await search.fill('xyz-E2E-0000-???');
  await expect(page.locator('#noResults')).toBeVisible();
  await search.fill('');
  await expect(page.locator('.ann-card:visible')).toHaveCount(total);
  await page.locator('[data-filter=pinned]').click();
  await expect(page.locator('.ann-card:not(.pinned):visible')).toHaveCount(0);
  await page.locator('[data-filter=all]').click();
  const title = await cards.first().locator('.ann-card-title').innerText();
  await search.fill(title);
  await cards.first().locator('button').first().click();
  await expect(page.locator('#amTitle')).toHaveText(title);
  await page.keyboard.press('Escape');
  await expect(page.locator('#annModal')).toBeHidden();
});

for (const route of ['/chuyen-can', '/don-cua-toi', '/admin/dashboard']) {
  test('Khách cần đăng nhập ' + route, async ({ page }) => {
    await page.goto(route);
    expect(new URL(page.url()).pathname).toBe(route.startsWith('/admin') ? '/admin/login' : '/login');
    await expect(page.locator('input[type=password]')).toBeVisible();
  });
}
