import { sheetCode } from '@/lib/drawing';
import { cn } from '@/lib/utils';

/**
 * Kepala section bergaya lembar gambar kerja: nomor lembar, label (eyebrow dari admin),
 * garis rambut yang memanjang, dan kode lembar di ujung kanan. Dipakai semua section beranda
 * agar halaman terbaca sebagai satu set gambar.
 */
export function SheetLabel({ index, label, className, code, as: Tag = 'p' }: { index: number; label: string; className?: string; code?: string; as?: 'p' | 'h2' }) {
    const no = String(index).padStart(2, '0');

    return (
        <div className={cn('flex items-center gap-4', className)}>
            <span aria-hidden="true" className="grid h-7 min-w-7 place-items-center bg-[var(--site-fg)] px-1.5 font-mono text-[0.7rem] font-medium text-[var(--site-bg)]">
                {no}
            </span>
            <Tag className="eyebrow min-w-0 truncate text-[var(--site-fg)] sm:shrink-0">{label}</Tag>
            <span aria-hidden="true" className="relative h-px min-w-6 flex-1 bg-[var(--site-line)]">
                <span className="absolute top-1/2 right-0 h-2 w-px -translate-y-1/2 bg-[var(--site-line)]" />
            </span>
            <span aria-hidden="true" className="hidden font-mono text-[0.68rem] tracking-[0.14em] text-[var(--site-muted)] uppercase sm:inline">
                {sheetCode(code ?? `RB—${no}`)}
            </span>
        </div>
    );
}

/** Empat tanda siku di sudut elemen (seperti tanda potong/registrasi pada lembar cetak). */
export function CornerTicks({ className, size = 'h-3 w-3' }: { className?: string; size?: string }) {
    const base = cn('pointer-events-none absolute border-current', size);

    return (
        <span aria-hidden="true" className={cn('pointer-events-none absolute inset-0', className)}>
            <span className={cn(base, 'top-0 left-0 border-t-2 border-l-2')} />
            <span className={cn(base, 'top-0 right-0 border-t-2 border-r-2')} />
            <span className={cn(base, 'bottom-0 left-0 border-b-2 border-l-2')} />
            <span className={cn(base, 'right-0 bottom-0 border-r-2 border-b-2')} />
        </span>
    );
}
