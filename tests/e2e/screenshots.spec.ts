import { test } from '@playwright/test';
import { login, prepare } from './helpers';

/**
 * Tangkapan layar 375 / 768 / 1440 untuk halaman publik & admin → docs/screenshots/.
 * Jalankan: npx playwright test screenshots
 */
const WIDTHS = [375, 768, 1440];
const PUBLIC = [
    ['beranda', '/'],
    ['layanan', '/layanan'],
    ['layanan-detail', '/layanan/kepatuhan-pajak-korporat'],
    ['studi-kasus', '/studi-kasus'],
    ['tentang', '/tentang'],
    ['wawasan', '/wawasan'],
    ['karier', '/karier'],
    ['kontak', '/kontak'],
    ['en-home', '/en'],
    ['404', '/tidak-ada'],
];
const ADMIN = [
    ['admin-dasbor', '/admin'],
    ['admin-kanban', '/admin/papan-prospek'],
    ['admin-prospek', '/admin/prospek'],
    ['admin-layanan', '/admin/layanan'],
    ['admin-pengaturan', '/admin/pengaturan'],
    ['admin-media', '/admin/pustaka-media'],
];

for (const width of WIDTHS) {
    test(`publik ${width}px`, async ({ browser }) => {
        const ctx = await browser.newContext({ viewport: { width, height: width < 800 ? 812 : 900 } });
        const page = await ctx.newPage();
        await prepare(page);
        for (const [name, path] of PUBLIC) {
            await page.goto(path, { waitUntil: 'networkidle' });
            await page.waitForTimeout(1600);
            await page.screenshot({ path: `docs/screenshots/${name}-${width}.png` });
        }
        await ctx.close();
    });

    test(`admin ${width}px`, async ({ browser }) => {
        const ctx = await browser.newContext({ viewport: { width, height: width < 800 ? 812 : 900 } });
        const page = await ctx.newPage();
        await page.goto('/admin/login');
        await page.waitForTimeout(1200);
        await page.screenshot({ path: `docs/screenshots/admin-login-${width}.png` });
        await login(page);
        for (const [name, path] of ADMIN) {
            await page.goto(path, { waitUntil: 'networkidle' });
            await page.waitForTimeout(1200);
            await page.screenshot({ path: `docs/screenshots/${name}-${width}.png` });
        }
        await ctx.close();
    });
}
