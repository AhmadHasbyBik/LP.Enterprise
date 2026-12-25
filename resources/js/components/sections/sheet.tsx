import { ArrowUpRight } from 'lucide-react';
import type { CSSProperties, ReactNode } from 'react';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { sheetCode } from '@/lib/drawing';
import { cn } from '@/lib/utils';
import { CornerTicks, SheetLabel } from './home/sheet-label';

export { CornerTicks, SheetLabel };

/** Nomor dua digit (01, 02, …). */
export const pad = (n: number) => String(n).padStart(2, '0');

/** Kode lembar, mis. code('LY', 3) → "LY—03". */
export const code = (prefix: string, n: number) => sheetCode(`${prefix}—${pad(n)}`);

export interface MetaCell {
    label: string;
    value: ReactNode;
}

/**
 * Kotak judul gambar (title block): sel bergaris dengan label mono kecil dan nilai.
 * Dipakai untuk ringkasan data proyek, fakta lowongan, dan kepala halaman.
 */
export function TitleBlock({ cells, className, cellClassName, columns }: { cells: MetaCell[]; className?: string; cellClassName?: string; columns?: number }) {
    const n = columns ?? cells.length;

    return (
        <dl
            className={cn('grid grid-cols-2 border-t border-l border-[var(--site-line)] md:[grid-template-columns:repeat(var(--cols),minmax(0,1fr))]', className)}
            style={{ '--cols': n } as CSSProperties}
        >
            {cells.map((c, i) => (
                <div key={c.label + i} className={cn('min-w-0 border-r border-b border-[var(--site-line)] px-4 py-3.5 md:px-5 md:py-4', cells.length % 2 === 1 && i === cells.length - 1 && 'col-span-2 md:col-span-1', cellClassName)}>
                    <dt className="font-mono text-[0.6rem] tracking-[0.16em] text-[var(--site-muted)] uppercase">{c.label}</dt>
                    <dd className="mt-1.5 text-[0.9375rem] leading-snug font-medium break-words">{c.value}</dd>
                </div>
            ))}
        </dl>
    );
}

/** Kepala section halaman dalam: SheetLabel, judul split-reveal, dan teks pendamping opsional. */
export function SectionIntro({
    index,
    label,
    sheet,
    title,
    text,
    children,
    className,
    titleClassName,
}: {
    index: number;
    label: string;
    sheet?: string;
    title?: string;
    text?: ReactNode;
    children?: ReactNode;
    className?: string;
    titleClassName?: string;
}) {
    return (
        <div className={className}>
            <SheetLabel index={index} label={label} code={sheet} />
            {(title || text || children) && (
                <div className="mt-[clamp(2rem,4vw,3.75rem)] grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-end">
                    {title && <SplitReveal text={title} className={cn('display text-display-lg lg:col-span-7', titleClassName)} />}
                    {(text || children) && (
                        <Reveal delay={0.1} className="lg:col-span-4 lg:col-start-9">
                            {text && <p className="border-l-2 border-signal-500 pl-5 text-[var(--site-muted)]">{text}</p>}
                            {children}
                        </Reveal>
                    )}
                </div>
            )}
        </div>
    );
}

/** Kotak panah persegi (tautan kartu/baris). */
export function ArrowBox({ className, size = 'h-11 w-11' }: { className?: string; size?: string }) {
    return (
        <span className={cn('grid shrink-0 place-items-center bg-ink-950 text-paper-50 transition-colors duration-500 group-hover:bg-signal-500 group-hover:text-ink-950', size, className)}>
            <ArrowUpRight className="h-4 w-4 transition-transform duration-500 group-hover:rotate-45" aria-hidden="true" />
        </span>
    );
}

/** Gambar berbingkai bergaya lembar: tanda siku, label detail, dan keterangan di kaki. */
export function SheetFigure({ children, label, caption, className, ticks = 'text-signal-400' }: { children: ReactNode; label?: string; caption?: string; className?: string; ticks?: string }) {
    return (
        <figure className={cn('relative', className)}>
            <div className="relative overflow-hidden">
                {children}
                <CornerTicks className={cn('m-3', ticks)} size="h-4 w-4" />
                {label && <span className="absolute top-3 left-3 ml-6 bg-ink-950/80 px-2 py-1 font-mono text-[0.62rem] tracking-[0.14em] text-paper-50 uppercase backdrop-blur">{label}</span>}
            </div>
            {caption && (
                <figcaption className="flex items-center gap-3 border-x border-b border-[var(--site-line)] px-4 py-2.5 font-mono text-[0.62rem] tracking-[0.14em] text-[var(--site-muted)] uppercase">
                    <span aria-hidden="true" className="h-1.5 w-1.5 shrink-0 bg-signal-500" />
                    <span className="min-w-0 truncate">{caption}</span>
                </figcaption>
            )}
        </figure>
    );
}

/** Pita kecil penanda (mono, huruf besar) untuk status/tipe. */
export function Tag({ children, className, tone = 'line' }: { children: ReactNode; className?: string; tone?: 'line' | 'solid' | 'accent' }) {
    return (
        <span
            className={cn(
                'inline-flex items-center gap-1.5 px-2 py-1 font-mono text-[0.62rem] leading-none tracking-[0.12em] uppercase',
                tone === 'line' && 'border border-[var(--site-line)] text-[var(--site-fg)]',
                tone === 'solid' && 'bg-ink-950 text-paper-50',
                tone === 'accent' && 'bg-signal-400 text-ink-950',
                className,
            )}
        >
            {children}
        </span>
    );
}

/** Koordinat desimal → derajat-menit (mis. 06°12′S 106°51′E). */
export function dms(lat: number, lng: number): string {
    const f = (v: number, pos: string, neg: string, w: number) => {
        const a = Math.abs(v);
        const d = Math.floor(a);
        const mnt = Math.round((a - d) * 60);

        return `${String(d).padStart(w, '0')}°${String(mnt).padStart(2, '0')}′${v >= 0 ? pos : neg}`;
    };

    return `${f(lat, 'N', 'S', 2)} ${f(lng, 'E', 'W', 3)}`;
}
