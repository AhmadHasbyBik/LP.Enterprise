import { expect, test } from '@playwright/test';
import { prepare } from './helpers';

test.beforeEach(async ({ page }) => prepare(page));

test('formulir konsultasi 3 langkah sampai halaman terima kasih', async ({ page }) => {
    await page.goto('/kontak');

    // Langkah 1: validasi klien
    await page.getByRole('button', { name: 'Lanjut' }).click();
    await expect(page.getByRole('alert').first()).toBeVisible();

    await page.getByRole('checkbox', { name: /Kepatuhan rutin/ }).check({ force: true });
    await page.getByRole('button', { name: 'Lanjut' }).click();

    // Langkah 2
    await page.getByLabel(/Nama perusahaan/).fill('PT Uji Otomatis');
    await page.getByRole('button', { name: 'Lanjut' }).click();

    // Langkah 3
    await page.getByLabel(/Nama lengkap/).fill('Penguji Playwright');
    await page.getByRole('textbox', { name: /Email/ }).fill('playwright@example.com');
    await page.getByRole('textbox', { name: /Nomor ponsel/ }).fill('081234567890');
    await page.getByRole('checkbox').last().check();
    await page.waitForTimeout(3200); // lolos batas waktu anti-bot
    await page.getByRole('button', { name: /Kirim/ }).click();

    await page.waitForURL(/\/kontak\/terima-kasih/);
    await expect(page.locator('h1')).toBeVisible();
});
