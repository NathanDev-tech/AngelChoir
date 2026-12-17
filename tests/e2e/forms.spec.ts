import type { Locator } from '@playwright/test';
import { test, expect } from './fixtures';

// The browser runs constraint validation and the site's submit handlers.
// The final listener stops navigation and records whether the site rejected the data.
async function wouldSubmit(form: Locator) {
  return form.evaluate((node: HTMLFormElement) => {
    let accepted = false;
    const stop = (event: SubmitEvent) => {
      accepted = !event.defaultPrevented;
      event.preventDefault();
    };
    window.addEventListener('submit', stop);
    try {
      node.requestSubmit();
      return accepted;
    } finally {
      window.removeEventListener('submit', stop);
    }
  });
}

const valid: Record<string, string> = {
  email: 'choir@example.invalid', name: 'Ca viên thử', password: 'E2e-Example-123',
  password_confirm: 'E2e-Example-123', otp: '012345', phone: '0900000000', motivation: 'Tập hát',
};

for (const route of ['/login', '/admin/login', '/register', '/verify-otp', '/gia-nhap']) {
  test('Biểu mẫu trống và sai định dạng ' + route, async ({ page, context, audit }) => {
    // Defense in depth for fetch(), form.submit() and handlers that stop propagation.
    await context.route('**/*', route => ['GET', 'HEAD', 'OPTIONS'].includes(route.request().method())
      ? route.continue() : route.fulfill({ status: 204 }));
    await page.goto(route);
    const forms = page.locator('form:visible');
    if (route === '/gia-nhap' && !await forms.count()) {
      await expect(page.locator('main a[href^="/login"]').first()).toBeVisible();
      audit.log('auth-required', 'Phiếu gia nhập chỉ hiển thị khi đã đăng nhập');
      return;
    }
    expect(await forms.count()).toBeGreaterThan(0);
    for (const form of await forms.all()) {
      const fields = await form.locator('input:visible:enabled,textarea:visible:enabled').all();
      expect(fields.length).toBeGreaterThan(0);
      for (const input of fields) await input.fill('');
      expect(await wouldSubmit(form), 'Cho gửi khi toàn bộ form trống').toBe(false);
      for (const field of fields) {
        const name = (await field.getAttribute('name'))!;
        await field.fill(valid[name] || 'Test');
      }
      for (const field of fields) {
        const name = (await field.getAttribute('name'))!;
        const original = await field.inputValue();
        if (name === 'otp' || name === 'name') {
          expect(original).toBe(valid[name]);
          await expect(field).toHaveJSProperty('validationMessage', '');
        }
        const cases = [''];
        if (name === 'email') cases.push('sai-email');
        if (name === 'name' || name === 'motivation') cases.push('   ');
        if (name === 'name') cases.push('\u00a0\u200b');
        if (name === 'phone' || name === 'otp') cases.push('abcdef');
        if (name === 'otp') cases.push('12a456', '12 456');
        if (name === 'password_confirm') cases.push('KhongTrung123');
        if (name === 'password' && route === '/register') cases.push('abc');
        // No password format policy at login. Exercise a dummy value with an invalid email.
        if (name === 'password' && route.endsWith('/login')) cases.push('x');
        for (const value of cases) {
          const label = name + (value ? '-invalid' : '-empty');
          audit.stage(label);
          await field.fill(value);
          if (name === 'password' && value) {
            if (route === '/register') await form.locator('[name=password_confirm]').fill(value);
            else await form.locator('[name=email]').fill('sai-email');
          }
          const accepted = await wouldSubmit(form);
          audit.log('field', label + ' accepted=' + accepted);
          if (accepted) {
            audit.issue('validation', label + ' được phép gửi ở phía trình duyệt');
            await audit.capture(label);
          }
          await field.fill(original);
          if (name === 'password' && value) {
            if (route === '/register') await form.locator('[name=password_confirm]').fill(valid.password);
            else await form.locator('[name=email]').fill(valid.email);
          }
        }
      }
    }
    for (const toggle of await page.locator('.pwd-toggle,#eyeBtn').all()) {
      const id = await toggle.getAttribute('aria-controls');
      const field = page.locator('#' + id);
      await toggle.click();
      await expect(field).toHaveAttribute('type', 'text');
      await toggle.click();
      await expect(field).toHaveAttribute('type', 'password');
    }
  });
}

test('Bộ lọc lịch trống và sai định dạng', async ({ page }) => {
  await page.goto('/lich');
  const month = page.locator('input[type=month]');
  const period = page.locator('select[name=period]');
  for (const value of ['', 'sai-2026-99']) {
    // Chromium does not allow fill() with an invalid month or a nonexistent option.
    for (const field of [month, period]) {
      await field.evaluate((el: HTMLInputElement | HTMLSelectElement, v) => { el.value = v; }, value);
      await expect(field).toHaveValue('');
    }
    await page.locator('.filter-card button[type=submit]').click();
    await expect(page.locator('#listViewPanel')).toBeVisible();
    await expect(period).toHaveValue('upcoming');
  }
  await page.goto('/lich?month=2026-99&period=unknown&kind=unknown');
  await expect(page.locator('.schedule-wrap')).toBeVisible();
  await expect(month).toHaveValue('');
  await expect(period).toHaveValue('upcoming');
});
