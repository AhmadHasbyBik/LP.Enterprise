import { expect, test } from '@playwright/test';
import { collectConsoleErrors, prepare } from './helpers';

const PAGES = ['/', '/tentang', '/layanan', '/studi-kasus', '/wawasan', '/karier', '/kontak', '/kebijakan-privasi', '/en', '/en/about', '/en/services', '/en/case-studies', '/en/insights', '/en/careers', '/en/contact', '/en/privacy-policy'];

test.beforeEach(async ({ page }) => prepare(page));

test('semua halaman utama tampil tanpa error konsol', async ({ page }) => {
    const errors = collectConsoleErrors(page);

    for (const path of PAGES) {
        const res = await page.goto(path, { waitUntil: 'networkidle' });
        expect(res?.status(), path).toBe(200);
        await expect(page.locator('h1').first(), path).toBeVisible();
        await expect(page.locator('a[href="#main"]').first(), `${path} skip link`).toBeAttached();
        expect(await page.locator('link[rel="alternate"][hreflang="x-default"]').count(), path).toBe(1);
    }

    expect(errors).toEqual([]);
});

test('tidak ada tautan internal yang rusak', async ({ page, request }) => {
    const seen = new Set<string>();
    const queue = ['/', '/en'];
    const broken: string[] = [];

    while (queue.length && seen.size < 120) {
        const path = queue.shift()!;
        if (seen.has(path)) continue;
        seen.add(path);

        const res = await page.goto(path, { waitUntil: 'domcontentloaded' });
        if (!res || res.status() >= 400) {
            broken.push(`${path} → ${res?.status()}`);
            continue;
        }

        const hrefs = await page.$$eval('a[href]', (as) => as.map((a) => (a as HTMLAnchorElement).href));
        for (const href of hrefs) {
            const url = new URL(href);
            if (url.origin !== new URL(page.url()).origin || url.pathname.startsWith('/admin') || url.pathname.startsWith('/storage')) continue;
            const p = url.pathname;
            if (!seen.has(p) && !queue.includes(p)) queue.push(p);
        }
    }

    // Aset & feed
    for (const p of ['/sitemap.xml', '/robots.txt', '/wawasan/rss.xml', '/en/insights/rss.xml', '/site.webmanifest', '/favicon.svg', '/images/og-default.jpg']) {
        const r = await request.get(p);
        if (r.status() >= 400) broken.push(`${p} → ${r.status()}`);
    }

    expect(broken, `Diperiksa ${seen.size} halaman`).toEqual([]);
    expect(seen.size).toBeGreaterThan(30);
});

test('pengalih bahasa membuka halaman padanan', async ({ page }) => {
    await page.goto('/layanan');
    await page.locator('main a[href*="/layanan/"]').first().click();
    await page.waitForURL(/\/layanan\/.+/);
    const idUrl = page.url();

    await page.getByRole('link', { name: /^EN$|English/ }).first().click();
    await page.waitForURL(/\/en\/services\/.+/);
    await expect(page.locator('html')).toHaveAttribute('lang', 'en');

    await page.getByRole('link', { name: /^ID$|Bahasa Indonesia/ }).first().click();
    await page.waitForURL(idUrl);
    await expect(page.locator('html')).toHaveAttribute('lang', 'id');
});

test('halaman 404 bermerek', async ({ page }) => {
    const res = await page.goto('/tidak-ada-halaman-ini');
    expect(res?.status()).toBe(404);
    await expect(page.getByText('404').first()).toBeAttached();
    await expect(page.getByRole('link', { name: /Beranda|Kembali/i }).first()).toBeVisible();
});

test('navigasi keyboard: skip link memindahkan fokus ke konten', async ({ page }) => {
    await page.goto('/');
    await page.keyboard.press('Tab');
    const skip = page.locator('a[href="#main"]').first();
    await expect(skip).toBeFocused();
    await page.keyboard.press('Enter');
    await expect(page).toHaveURL(/#main$/);
});

test('mode gerak dikurangi tetap menampilkan konten', async ({ browser }) => {
    const ctx = await browser.newContext({ reducedMotion: 'reduce', viewport: { width: 1440, height: 900 } });
    const page = await ctx.newPage();
    await prepare(page);
    const errors = collectConsoleErrors(page);
    await page.goto('/', { waitUntil: 'networkidle' });
    await expect(page.locator('h1')).toBeVisible();
    await expect(page.locator('h1')).toHaveCSS('opacity', '1');
    // Proses tidak dipin saat gerak dikurangi — semua langkah terbaca.
    await page.locator('[data-section="process"]').scrollIntoViewIfNeeded();
    await expect(page.locator('[data-section="process"] h3').last()).toBeVisible();
    expect(errors).toEqual([]);
    await ctx.close();
});

// Regresi: section beranda yang dipin GSAP (pin-spacer) sempat membuat React crash
// saat berpindah halaman lewat tautan, sehingga halaman tujuan kosong.
test('navigasi klien dari beranda yang sudah digulir tidak membuat halaman kosong', async ({ page }) => {
    const errors = collectConsoleErrors(page);
    const routes: Array<[string, string]> = [
        ['/', '/studi-kasus'],
        ['/', '/karier'],
        ['/tentang', '/layanan'],
        ['/en', '/en/case-studies'],
    ];

    for (const [from, to] of routes) {
        await page.goto(from, { waitUntil: 'networkidle' });

        for (let i = 0; i < 30; i++) {
            await page.mouse.wheel(0, 700);
            await page.waitForTimeout(40);
        }

        await page.waitForTimeout(600);
        await page.evaluate((href) => {
            const link = [...document.querySelectorAll('a')].find((a) => new URL(a.href).pathname === href);

            if (!link) {
                throw new Error(`Tautan ${href} tidak ditemukan`);
            }

            link.click();
        }, to);
        await page.waitForURL(`**${to}`);
        await expect(page.locator('main h1').first(), `${from} → ${to}`).toBeVisible();
        await expect(page.locator('header').first(), `${from} → ${to}`).toBeAttached();
    }

    expect(errors).toEqual([]);
});
