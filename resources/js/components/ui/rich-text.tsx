import { cn } from '@/lib/utils';

/** HTML dari rich editor (sudah disanitasi di server dengan HTMLPurifier). */
export function RichText({ html, className }: { html: string | null | undefined; className?: string }) {
    if (!html) {
        return null;
    }

    return <div className={cn('prose-site', className)} dangerouslySetInnerHTML={{ __html: html }} />;
}
