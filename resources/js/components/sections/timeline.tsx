import { m } from 'framer-motion';
import { useMotion } from '@/components/motion/motion-context';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';

interface Milestone {
    year: string;
    title: string;
    text: string;
}

/**
 * Perjalanan perusahaan sebagai jadwal konstruksi: setiap tonggak satu baris dengan batang
 * realisasi dari tahun pertama sampai tahun tonggak itu, diakhiri penanda belah ketupat.
 * Batang terisi saat baris masuk layar (transform saja).
 */
export function Timeline({ items }: { items: Milestone[] }) {
    const { reduced, lowEnd } = useMotion();
    const t = useT();
    const still = reduced || lowEnd;
    const years = items.map((it, i) => {
        const y = parseInt(it.year, 10);

        return Number.isNaN(y) ? i : y;
    });
    const min = Math.min(...years);
    const max = Math.max(...years);
    const span = Math.max(1, max - min);
    const pos = (y: number) => ((y - min) / span) * 100;
    const ticks = Array.from({ length: Math.min(span, 24) + 1 }, (_, i) => min + Math.round((i * span) / Math.min(span, 24)));

    return (
        <div className="border-t-[3px] border-[var(--site-fg)]">
            {/* kepala kolom: tahun & penggaris skala */}
            <div aria-hidden="true" className="hidden grid-cols-12 gap-x-10 border-b border-[var(--site-line)] font-mono text-[0.62rem] tracking-[0.16em] text-[var(--site-muted)] uppercase lg:grid">
                <span className="col-span-2 py-3">{t('sheet.timeline.year')}</span>
                <span className="col-span-4 py-3">{t('sheet.timeline.milestone')}</span>
                <div className="relative col-span-6 h-10">
                    {ticks.map((y, i) => (
                        <span key={y + '-' + i} className={i === ticks.length - 1 ? 'absolute inset-y-0 right-0 flex items-center border-r border-[var(--site-line)] pr-1.5' : 'absolute inset-y-0 flex items-center border-l border-[var(--site-line)] pl-1.5'} style={i === ticks.length - 1 ? undefined : { left: `${pos(y)}%` }}>
                            {(i === 0 || i === ticks.length - 1 || (i % 4 === 0 && i < ticks.length - 2)) && <span className="num tracking-normal">{y}</span>}
                        </span>
                    ))}
                </div>
            </div>

            <ol>
                {items.map((it, i) => {
                    const p = pos(years[i]);

                    return (
                        <li key={it.year + it.title} className="group grid grid-cols-[auto_1fr] gap-x-6 gap-y-4 border-b border-[var(--site-line)] py-7 transition-colors duration-500 hover:bg-paper-50/70 lg:grid-cols-12 lg:gap-x-10 lg:py-9">
                            <p className="display text-[clamp(2.25rem,1.4rem+2.6vw,4rem)] leading-[0.85] tracking-[-0.02em] [font-stretch:66%] [font-weight:700] lg:col-span-2">
                                {it.year}
                                <span aria-hidden="true" className="mt-2 block font-mono text-[0.6rem] font-normal tracking-[0.16em] text-[var(--site-muted)]">
                                    M-{String(i + 1).padStart(2, '0')}
                                </span>
                            </p>
                            <div className="lg:col-span-4">
                                <h3 className="font-display text-heading-md font-semibold tracking-tight [font-stretch:80%]">{it.title}</h3>
                                <p className="mt-2 max-w-[48ch] text-[0.9375rem] leading-relaxed text-[var(--site-muted)]">{it.text}</p>
                            </div>
                            <div aria-hidden="true" className="relative col-span-2 h-10 self-center lg:col-span-6">
                                <div className="absolute inset-0 border border-dashed border-[var(--site-line)]" />
                                <m.div
                                    className="absolute inset-y-[6px] left-0 origin-left bg-gradient-to-r from-steel-700 to-steel-500"
                                    style={{ width: `${Math.max(p, 1.5)}%` }}
                                    initial={still ? false : { scaleX: 0 }}
                                    whileInView={{ scaleX: 1 }}
                                    viewport={{ once: true, amount: 0.8 }}
                                    transition={{ duration: 1.1, ease: ease.out, delay: 0.1 }}
                                >
                                </m.div>
                                <m.span
                                    className="absolute top-1/2 h-3.5 w-3.5 -translate-x-1/2 -translate-y-1/2 rotate-45 border-2 border-[var(--site-bg)] bg-signal-500"
                                    style={{ left: `${Math.max(p, 1.5)}%` }}
                                    initial={still ? false : { opacity: 0 }}
                                    whileInView={{ opacity: 1 }}
                                    viewport={{ once: true, amount: 0.8 }}
                                    transition={{ duration: 0.3, delay: 1 }}
                                />
                            </div>
                        </li>
                    );
                })}
            </ol>
        </div>
    );
}
