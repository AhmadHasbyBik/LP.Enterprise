import { defineConfig, devices } from '@playwright/test';

/**
 * Uji end-to-end. Jalankan server lebih dulu (php artisan serve) dengan data contoh (migrate:fresh --seed),
 * lalu: npx playwright test
 */
export default defineConfig({
    testDir: 'tests/e2e',
    timeout: 90_000,
    expect: { timeout: 10_000 },
    fullyParallel: false,
    workers: 1,
    reporter: [['list']],
    use: {
        baseURL: process.env.E2E_BASE_URL ?? 'http://127.0.0.1:8000',
        channel: process.env.E2E_CHANNEL ?? 'chrome',
        trace: 'retain-on-failure',
        locale: 'id-ID',
    },
    projects: [
        { name: 'desktop', use: { ...devices['Desktop Chrome'], channel: process.env.E2E_CHANNEL ?? 'chrome', viewport: { width: 1440, height: 900 } } },
    ],
});
