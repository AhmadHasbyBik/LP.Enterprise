import { useT } from '@/lib/i18n';

export function PreviewBanner({ show }: { show?: boolean }) {
    const t = useT();

    if (!show) {
        return null;
    }

    return <div className="fixed inset-x-0 top-0 z-[80] bg-vermilion-600 py-1.5 text-center font-mono text-xs text-white">{t('common.preview')}</div>;
}
