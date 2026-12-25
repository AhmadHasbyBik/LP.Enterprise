import { m } from 'framer-motion';
import type { ReactNode } from 'react';
import { BlueprintArt } from '@/components/art/blueprint-art';
import type { BlueprintVariant } from '@/components/art/blueprint-art';
import { Breadcrumbs } from '@/components/layout/breadcrumbs';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { sheetCode } from '@/lib/drawing';
import { useT } from '@/lib/i18n';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';
import { CornerTicks, TitleBlock } from './sheet';
import type { MetaCell } from './sheet';

interface PageHeroProps {
    eyebrow?: string;
    title: string;
    lead?: string | null;
    /** Kode lembar di kepala & kotak judul, mis. "LY—00". */
    sheet?: string;
    /** Gambar garis teknis di sisi kanan (desktop) bila tidak ada aside. */
    art?: BlueprintVariant;
    /** Keterangan di kaki gambar teknis. */
    caption?: string;
    aside?: ReactNode;
    /** Sel kotak judul (title block) di kaki hero. */
    meta?: MetaCell[];
    children?: ReactNode;
    className?: string;
}

/** Judul pendek → huruf besar sempit raksasa (seperti beranda); judul panjang → huruf normal agar tetap terbaca. */
function isShort(title: string) {
    return title.length <= 32;
}

/**
 * Hero halaman dalam sebagai kepala lembar gambar kerja: strip kepala (label, skala, kode lembar),
 * remah roti sebagai jalur berkas, judul sempit raksasa, gambar garis teknis, dan kotak judul berisi data halaman.
 */
export function PageHero({ eyebrow, title, lead, sheet = 'RB—00', art, caption, aside, meta, children, className }: PageHeroProps) {
    const t = useT();
    const { reduced, introReady } = useMotion();
    const short = isShort(title);
    const side =
        aside ??
        (art ? (
            <div className="relative hidden md:block">
                <div className="relative aspect-[4/3] border border-paper-100/15 bg-ink-900/40 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.04)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.04)_1px,transparent_1px)] [background-size:1rem_1rem]">
                    <BlueprintArt variant={art} className="absolute inset-0 h-full w-full p-[6%] text-paper-100" />
                    <CornerTicks className="m-2.5 text-signal-400" size="h-3.5 w-3.5" />
                    <span aria-hidden="true" className="absolute top-3 left-3 ml-6 font-mono text-[0.6rem] tracking-[0.16em] text-paper-100/55 uppercase">
                        {t('sheet.detail')} 01
                    </span>
                </div>
                <p aria-hidden="true" className="flex items-center gap-3 border-x border-b border-paper-100/15 px-4 py-2.5 font-mono text-[0.6rem] tracking-[0.14em] text-paper-100/50 uppercase">
                    <span className="h-1.5 w-1.5 shrink-0 bg-signal-400" />
                    <span className="min-w-0 truncate">{caption ?? t(`sheet.art.${art}`)}</span>
                    <span className="ml-auto shrink-0">1:200</span>
                </p>
            </div>
        ) : null);

    return (
        <section data-tone="dark" className={cn('grain relative overflow-hidden bg-ink-950 text-paper-100', className)}>
            {/* Kertas cetak biru: grid minor + mayor, cahaya kobalt tipis */}
            <div aria-hidden="true" className="pointer-events-none absolute inset-0">
                <div className="absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.035)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.035)_1px,transparent_1px)] [background-size:1.5rem_1.5rem]" />
                <div className="absolute inset-0 [background-image:linear-gradient(to_bottom,rgb(243_244_246/0.055)_1px,transparent_1px),linear-gradient(to_right,rgb(243_244_246/0.055)_1px,transparent_1px)] [background-size:7.5rem_7.5rem]" />
                <div className="absolute -top-[40%] right-[-12%] h-[80vh] w-[65vw] bg-[radial-gradient(closest-side,rgb(39_83_216/0.34),transparent)]" />
            </div>

            <div className="container-site relative z-[2] pt-[calc(var(--header-h)+clamp(1.25rem,3vw,2.5rem))] pb-[clamp(2.5rem,5vw,4.5rem)]">
                {/* Strip kepala lembar */}
                <m.div
                    initial={reduced ? false : { y: 10 }}
                    animate={introReady ? { y: 0 } : undefined}
                    transition={{ duration: 0.8, ease: ease.out }}
                    className="flex items-stretch border border-paper-100/15 font-mono text-[0.64rem] tracking-[0.14em] uppercase"
                >
                    <p className="flex min-w-0 items-center gap-3 px-3.5 py-2.5 text-paper-100/85 sm:px-4">
                        <span aria-hidden="true" className="h-2 w-2 shrink-0 bg-signal-400" />
                        <span className="min-w-0 truncate">{eyebrow}</span>
                    </p>
                    <span aria-hidden="true" className="ml-auto hidden items-center border-l border-paper-100/15 px-4 text-paper-100/50 md:flex">
                        {t('sheet.rev')} 03
                    </span>
                    <span aria-hidden="true" className="hidden items-center border-l border-paper-100/15 px-4 text-paper-100/50 lg:flex">
                        {t('sheet.status')}
                    </span>
                    <span aria-hidden="true" className="ml-auto flex shrink-0 items-center border-l border-paper-100/15 bg-paper-100/[0.04] px-3.5 whitespace-nowrap text-paper-100/70 sm:px-4 md:ml-0">
                        {sheetCode(sheet)}
                    </span>
                </m.div>

                <Breadcrumbs className="mt-5" />

                <div className={cn('mt-[clamp(2rem,4.5vw,3.75rem)] grid grid-cols-1 gap-x-10 gap-y-10', side && 'lg:grid-cols-12 lg:items-end')}>
                    <div className={cn(side ? 'lg:col-span-7' : 'max-w-[68rem]')}>
                        <SplitReveal
                            text={title}
                            as="h1"
                            trigger="intro"
                            className={cn(
                                'display',
                                short
                                    ? 'text-[clamp(3rem,1rem+7.4vw,9rem)] leading-[0.86] tracking-[-0.03em] uppercase [font-stretch:66%] [font-weight:700]'
                                    : side
                                      ? 'max-w-[24ch] text-[clamp(2.2rem,1.1rem+3.4vw,4.6rem)] leading-[0.98] tracking-[-0.025em] [font-stretch:72%]'
                                      : 'max-w-[22ch] text-[clamp(2.3rem,1rem+4.4vw,5.75rem)] leading-[0.95] tracking-[-0.03em] [font-stretch:70%]',
                            )}
                        />
                        {lead && (
                            <Reveal delay={0.3}>
                                <p className="mt-7 max-w-[54ch] border-l-2 border-signal-400 pl-5 text-body-lg text-paper-100/72">{lead}</p>
                            </Reveal>
                        )}
                        {children}
                    </div>
                    {side && <div className="lg:col-span-5">{side}</div>}
                </div>

                {meta && meta.length > 0 && (
                    <Reveal delay={0.35} y={14} className="mt-[clamp(2.5rem,5vw,4rem)]">
                        <div className="relative">
                            <TitleBlock
                                cells={[...meta, { label: t('sheet.sheet'), value: <span className="font-mono text-[0.85rem] tracking-[0.06em]">{sheetCode(sheet)}</span> }]}
                                className="border-paper-100/15 [&>div]:border-paper-100/15"
                                cellClassName="[&_dd]:text-paper-50"
                            />
                            <span aria-hidden="true" className="hazard absolute right-0 bottom-0 hidden h-1.5 w-16 md:block" />
                        </div>
                    </Reveal>
                )}
            </div>
        </section>
    );
}
