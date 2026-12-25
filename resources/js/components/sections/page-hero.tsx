import { m } from 'framer-motion';
import type { ReactNode } from 'react';
import { Breadcrumbs } from '@/components/layout/breadcrumbs';
import { useMotion } from '@/components/motion/motion-context';
import { SplitReveal } from '@/components/motion/split-reveal';
import { lastWord, roman, Rule, SectionCover } from '@/components/sections/editorial';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';

export interface HeroMeta {
    label: string;
    value: ReactNode;
}

interface PageHeroProps {
    eyebrow?: string;
    title: string;
    lead?: string | null;
    /** Nomor bab halaman (1 = Layanan, 2 = Studi Kasus, …); tampil sebagai § dan angka Romawi di sampul. */
    chapter?: number;
    /** Label bab pengganti nomor (mis. "Lampiran" untuk halaman legal). */
    chapterLabel?: string;
    /** Kata yang diberi sapuan stabilo. Bawaan: kata terakhir judul. `[]` = tanpa penekanan. */
    emphasis?: string[];
    /** Ikhtisar di kaki hero, diset seperti tabel laporan keuangan (garis tebal + garis ganda penutup). */
    meta?: HeroMeta[];
    /** Isi kolom kanan (pelat gambar, angka hasil). Bila kosong dan ada `chapter`, tampil sampul bab. */
    aside?: ReactNode;
    /** Tampilkan sampul bab di kanan (desktop) bila tidak ada `aside`. */
    cover?: boolean;
    children?: ReactNode;
    className?: string;
}

/**
 * Pembuka bab halaman dalam, satu keluarga dengan hero beranda: garis tebal + baris kepala bergaris rambut
 * (nomor bab, eyebrow, remah roti), judul serif besar dengan kata terakhir berstabilo lime, lead, sampul bab
 * atau pelat di kanan, dan ikhtisar angka berpenutup garis ganda.
 */
export function PageHero({ eyebrow, title, lead, chapter, chapterLabel, emphasis, meta, aside, cover = true, children, className }: PageHeroProps) {
    const t = useT();
    const { reduced, introReady } = useMotion();
    const words = emphasis ?? [lastWord(title)];
    const length = title.length;
    const size = length > 60 ? 'text-[clamp(2.3rem,1.3rem+3vw,4.6rem)] leading-[1.02]' : length > 26 ? 'text-[clamp(2.6rem,1.3rem+4vw,6rem)] leading-[0.98]' : 'text-[clamp(3.4rem,1.5rem+6.6vw,9rem)] leading-[0.92]';
    const side = aside ?? (cover && chapter !== undefined ? <SectionCover numeral={roman(chapter)} kicker={title} label={`${t('editorial.chapter')} ${roman(chapter)}`} /> : null);
    // Tiga kolom di ponsel sangat sempit: nilai seperti "20 Desember 2026" ditumpuk agar tidak terpotong di tengah kata.
    const longFrom = meta?.length === 3 ? 12 : 18;
    const long = (meta ?? []).some((item) => typeof item.value === 'string' && item.value.length > longFrom);
    const label = chapterLabel ?? (chapter !== undefined ? `§ ${roman(chapter)}` : null);

    return (
        <section data-section="page_hero" className={cn('relative overflow-hidden bg-paper-100 text-ink-950', className)}>
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="ledger-columns absolute inset-0 opacity-45 [mask-image:linear-gradient(to_bottom,transparent,#000_18%,#000_65%,transparent)]" />
                <div className="absolute top-[4%] right-[-14%] h-[60vh] w-[48vw] rounded-full bg-lime-300/20 blur-[140px]" />
            </div>

            <div className="container-site relative pt-[calc(var(--header-h)+clamp(2.25rem,4.5vw,4rem))] pb-[clamp(3rem,6vw,5.5rem)]">
                <Rule strong intro />
                <m.div
                    className="flex flex-col gap-2 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:gap-6"
                    initial={reduced ? false : { y: 8 }}
                    animate={introReady ? { y: 0 } : undefined}
                    transition={{ duration: 0.8, ease: ease.out }}
                >
                    <p className="eyebrow flex items-center gap-3 text-ink-950">
                        <span aria-hidden="true" className="h-1.5 w-1.5 rotate-45 bg-lime-500" />
                        {label && <span className="num shrink-0 whitespace-nowrap text-[var(--site-accent-text)]">{label}</span>}
                        {eyebrow && <span className="min-w-0 truncate">{eyebrow}</span>}
                    </p>
                    <Breadcrumbs className="text-[0.72rem] tracking-[0.04em] sm:text-right" />
                </m.div>
                <Rule delay={0.15} intro />

                <div className={cn('grid gap-x-12 gap-y-12 pt-[clamp(2.5rem,5vw,4.5rem)]', side && 'lg:grid-cols-12')}>
                    <div className={cn(side ? 'lg:col-span-8' : 'max-w-[68rem]')}>
                        <SplitReveal text={title} as="h1" trigger="intro" delay={0.05} emphasis={words} emphasisMode={emphasis ? 'all' : 'last'} className={cn('mark-lime serif-display tracking-[-0.045em]', size)} />
                        {lead && (
                            <m.p
                                initial={reduced ? false : { y: 14 }}
                                animate={introReady ? { y: 0 } : undefined}
                                transition={{ duration: 0.9, ease: ease.out, delay: 0.4 }}
                                className="mt-[clamp(1.75rem,3.5vw,3rem)] max-w-[52ch] text-body-lg text-stone-700"
                            >
                                {lead}
                            </m.p>
                        )}
                        {children}
                    </div>
                    {side && <div className={cn('lg:col-span-4', !aside && 'hidden lg:block')}>{side}</div>}
                </div>

                {meta && meta.length > 0 && (
                    <div className="mt-[clamp(3rem,6vw,5rem)]">
                        <Rule strong intro delay={0.4} />
                        <dl className={cn('grid', long ? (meta.length >= 4 ? 'md:grid-cols-4' : meta.length === 3 ? 'md:grid-cols-3' : 'md:grid-cols-2') : meta.length >= 4 ? 'grid-cols-2 md:grid-cols-4' : meta.length === 3 ? 'grid-cols-3' : 'grid-cols-2')}>
                            {meta.map((item, i) => (
                                <m.div
                                    key={item.label}
                                    initial={reduced ? false : { opacity: 0, y: 12 }}
                                    animate={introReady ? { opacity: 1, y: 0 } : undefined}
                                    transition={{ duration: 0.9, ease: ease.out, delay: 0.55 + i * 0.08 }}
                                    className={cn(
                                        'flex min-w-0 flex-col-reverse justify-end border-ink-950/15 py-5 md:py-7',
                                        long
                                            ? cn('md:pr-8', i > 0 && 'border-t md:border-t-0 md:border-l md:pl-8')
                                            : meta.length === 3
                                            ? cn('pr-3 md:pr-8', i > 0 && 'border-l pl-3.5 md:pl-8')
                                            : cn(i % 2 === 1 ? 'border-l pl-5 md:pl-8' : 'pr-5 md:pr-8', i >= 2 && 'border-t md:border-t-0 md:border-l md:pl-8'),
                                    )}
                                >
                                    <dt className="mt-2.5 font-mono text-[0.68rem] tracking-[0.12em] text-stone-600 uppercase">{item.label}</dt>
                                    <dd className={cn('serif-display min-w-0 leading-tight tracking-[-0.02em] [overflow-wrap:anywhere]', long ? 'text-[clamp(1.3rem,1.1rem+0.6vw,1.7rem)]' : 'text-[clamp(1.5rem,1.15rem+1vw,2.25rem)]')}>{item.value}</dd>
                                </m.div>
                            ))}
                        </dl>
                        <span aria-hidden="true" className="rule-double block text-ink-950/70" />
                    </div>
                )}
            </div>
        </section>
    );
}
