/**
 * Analitik berbasis persetujuan (GA4 + Meta Pixel). Script hanya dimuat setelah pengguna setuju.
 * Event: lead_submit, whatsapp_click, phone_click, email_click, cta_click (label lokasi CTA).
 */
export type Consent = 'granted' | 'denied' | null;

const COOKIE = 'rangka_consent';
const CONSENT_EVENT = 'rangka:consent';
let loaded = false;
let config: { ga4: string | null; pixel: string | null } = { ga4: null, pixel: null };
const queue: [string, Record<string, unknown>][] = [];

export function getConsent(): Consent {
    if (typeof document === 'undefined') {
        return null;
    }

    const match = document.cookie.match(new RegExp(`(?:^|; )${COOKIE}=([^;]*)`));

    return match ? (match[1] as Consent) : null;
}

export function setConsent(value: Exclude<Consent, null>): void {
    const maxAge = 60 * 60 * 24 * 180;
    const secure = location.protocol === 'https:' ? '; Secure' : '';
    document.cookie = `${COOKIE}=${value}; Max-Age=${maxAge}; Path=/; SameSite=Lax${secure}`;
    window.dispatchEvent(new CustomEvent(CONSENT_EVENT, { detail: value }));

    if (value === 'granted') {
        loadAnalytics();
    }
}

export function configureAnalytics(ids: { ga4: string | null; pixel: string | null }): void {
    config = ids;

    if (getConsent() === 'granted') {
        loadAnalytics();
    }
}

function injectScript(src: string): void {
    const s = document.createElement('script');
    s.async = true;
    s.src = src;
    document.head.appendChild(s);
}

export function loadAnalytics(): void {
    if (loaded || typeof window === 'undefined') {
        return;
    }

    loaded = true;

    if (config.ga4) {
        window.dataLayer = window.dataLayer || [];
        window.gtag = function gtag() {
            // eslint-disable-next-line prefer-rest-params
            window.dataLayer!.push(arguments);
        };
        window.gtag('js', new Date());
        window.gtag('config', config.ga4, { anonymize_ip: true, send_page_view: true });
        injectScript(`https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(config.ga4)}`);
    }

    if (config.pixel) {
        const n: any = function (...args: unknown[]) {
            if (n.callMethod) {
                n.callMethod(...args);
            } else {
                n.queue.push(args);
            }
        };
        n.push = n;
        n.loaded = true;
        n.version = '2.0';
        n.queue = [];
        window.fbq = n;
        window._fbq = n;
        injectScript('https://connect.facebook.net/en_US/fbevents.js');
        n('init', config.pixel);
        n('track', 'PageView');
    }

    queue.splice(0).forEach(([name, params]) => track(name, params));
}

export function trackPageView(url: string, title: string): void {
    if (!loaded) {
        return;
    }

    window.gtag?.('event', 'page_view', { page_location: url, page_title: title });
    window.fbq?.('track', 'PageView');
}

const pixelMap: Record<string, string> = {
    lead_submit: 'Lead',
    whatsapp_click: 'Contact',
    phone_click: 'Contact',
    email_click: 'Contact',
};

export function track(name: string, params: Record<string, unknown> = {}): void {
    if (typeof window === 'undefined') {
        return;
    }

    if (!loaded) {
        if (getConsent() === 'granted') {
            queue.push([name, params]);
        }

        return;
    }

    window.gtag?.('event', name, params);

    if (window.fbq) {
        if (pixelMap[name]) {
            window.fbq('track', pixelMap[name], params);
        } else {
            window.fbq('trackCustom', name, params);
        }
    }
}

/** Delegasi klik global: tautan wa.me / tel: / mailto: dan elemen [data-cta]. */
export function installClickTracking(): () => void {
    const handler = (event: MouseEvent) => {
        const el = (event.target as HTMLElement | null)?.closest<HTMLElement>('a, button');

        if (!el) {
            return;
        }

        const href = el.getAttribute('href') ?? '';
        const location = el.dataset.ctaLocation ?? el.closest<HTMLElement>('[data-section]')?.dataset.section ?? 'unknown';

        if (/wa\.me|api\.whatsapp\.com/.test(href)) {
            track('whatsapp_click', { location });
        } else if (href.startsWith('tel:')) {
            track('phone_click', { location });
        } else if (href.startsWith('mailto:')) {
            track('email_click', { location });
        }

        if (el.dataset.cta !== undefined) {
            track('cta_click', { location, label: el.dataset.cta || el.textContent?.trim().slice(0, 60) });
        }
    };

    document.addEventListener('click', handler, { capture: true });

    return () => document.removeEventListener('click', handler, { capture: true });
}

/** Dipanggil setiap kali pengunjung mengubah pilihan cookie; mengembalikan fungsi pelepas. */
export function onConsentChange(callback: (value: Consent) => void): () => void {
    const handler = (event: Event) => callback((event as CustomEvent<Consent>).detail);
    window.addEventListener(CONSENT_EVENT, handler);

    return () => window.removeEventListener(CONSENT_EVENT, handler);
}
