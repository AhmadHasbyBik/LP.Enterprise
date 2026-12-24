import type { SharedProps } from '@/types';

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: SharedProps;
    }
}

declare global {
    interface Window {
        dataLayer?: unknown[];
        gtag?: (...args: unknown[]) => void;
        fbq?: ((...args: unknown[]) => void) & { callMethod?: unknown; queue?: unknown[]; loaded?: boolean; version?: string; push?: unknown };
        _fbq?: unknown;
    }

    interface Navigator {
        deviceMemory?: number;
        connection?: { saveData?: boolean; effectiveType?: string };
    }
}

export {};
