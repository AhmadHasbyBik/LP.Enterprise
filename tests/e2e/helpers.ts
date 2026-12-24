import type { Page } from '@playwright/test';

export const ADMIN_EMAIL = process.env.E2E_ADMIN_EMAIL ?? 'admin@rangkabangun.co.id';
export const ADMIN_PASSWORD = process.env.E2E_ADMIN_PASSWORD ?? 'GantiSegera!2026';

/** Lewati banner cookie & preloader agar uji stabil. */
export async function prepare(page: Page) {
    await page.addInitScript(() => {
        document.cookie = 'rangka_consent=denied; path=/';
        try {
            sessionStorage.setItem('rangka:visited', '1');
        } catch {}
    });
}

export function collectConsoleErrors(page: Page): string[] {
    const errors: string[] = [];
    page.on('console', (m) => {
        if (m.type() === 'error') errors.push(m.text());
    });
    page.on('pageerror', (e) => errors.push(e.message));

    return errors;
}

export async function login(page: Page, email = ADMIN_EMAIL, password = ADMIN_PASSWORD) {
    await page.goto('/admin/login');
    await page.getByLabel(/Alamat email|Email/i).fill(email);
    await page.getByLabel(/Kata sandi|Password/i).first().fill(password);
    await page.getByRole('button', { name: /Masuk|Sign in/i }).click();
    await page.waitForURL(/\/admin(\/)?$/);
}
