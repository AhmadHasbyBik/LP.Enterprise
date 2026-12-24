import { expect, test } from '@playwright/test';
import { collectConsoleErrors, login, prepare } from './helpers';

test('login admin & dasbor tampil', async ({ page }) => {
    const errors = collectConsoleErrors(page);
    await login(page);
    await expect(page.locator('.fi-header-heading')).toContainText(/Selamat (pagi|siang|sore|malam)/);
    await expect(page.locator('.fi-wi-stats-overview-stat').first()).toBeVisible();
    expect(errors.filter((e) => !e.includes('favicon'))).toEqual([]);
});

test('login gagal menampilkan pesan', async ({ page }) => {
    await page.goto('/admin/login');
    await page.getByLabel(/Alamat email|Email/i).fill('salah@example.com');
    await page.getByLabel(/Kata sandi|Password/i).first().fill('salah-sekali');
    await page.getByRole('button', { name: /Masuk/i }).click();
    await expect(page.locator('.fi-fo-field-wrp-error-message, [data-validation-error]').first()).toBeVisible();
});

test('ubah konten di admin → tampil di situs publik', async ({ page }) => {
    await login(page);
    await page.goto('/admin/halaman');
    await page.getByRole('link', { name: /Tentang/ }).first().click();
    await page.waitForURL(/\/admin\/halaman\/\d+\/edit/);
    await page.waitForLoadState('networkidle');

    const stamp = `Tentang Rangka ${Date.now().toString().slice(-5)}`;
    const title = page.getByLabel('Judul halaman').first();
    const original = await title.inputValue();
    await title.fill(stamp);
    await page.getByRole('button', { name: /Simpan perubahan|Simpan/ }).first().click();
    await expect(page.getByText('Data berhasil disimpan').first()).toBeVisible();

    const pub = await page.context().newPage();
    await prepare(pub);
    await pub.goto('/tentang');
    await expect(pub.locator('h1')).toContainText(stamp);
    await pub.close();

    // kembalikan
    await title.fill(original);
    await page.getByRole('button', { name: /Simpan perubahan|Simpan/ }).first().click();
    await expect(page.getByText('Data berhasil disimpan').first()).toBeVisible();
});

test('Kanban: seret prospek ke kolom lain', async ({ page }) => {
    await login(page);
    await page.goto('/admin/papan-prospek');
    await page.waitForLoadState('networkidle');
    const source = page.locator('[data-status="new"] [data-kanban-card]').first();
    await expect(source).toBeVisible();
    const id = await source.getAttribute('data-id');
    const target = page.locator('[data-status="contacted"]');

    const sb = (await source.boundingBox())!;
    const tb = (await target.boundingBox())!;
    // Mulai dari padding kartu (tautan/tombol di kartu sengaja tidak memicu seret).
    await page.mouse.move(sb.x + 6, sb.y + sb.height / 2);
    await page.mouse.down();
    await page.mouse.move(sb.x + 20, sb.y + sb.height / 2 + 10, { steps: 4 });
    await page.mouse.move(tb.x + tb.width / 2, tb.y + 40, { steps: 18 });
    await page.mouse.up();

    await expect(page.locator(`[data-status="contacted"] [data-id="${id}"]`)).toBeVisible();
    await page.reload();
    await expect(page.locator(`[data-status="contacted"] [data-id="${id}"]`)).toBeVisible();
});

test('sales hanya melihat menu CRM', async ({ page }) => {
    await login(page, 'sales@rangkabangun.co.id', 'Demo!2026rangka');
    await expect(page.locator('.fi-sidebar')).toContainText('Prospek');
    await expect(page.locator('.fi-sidebar')).not.toContainText('Layanan');
    const res = await page.goto('/admin/layanan');
    expect(res?.status()).toBe(403);
});
