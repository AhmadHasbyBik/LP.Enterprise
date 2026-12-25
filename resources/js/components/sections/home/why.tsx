import { usePage } from '@inertiajs/react';
import { m } from 'framer-motion';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { SplitReveal } from '@/components/motion/split-reveal';
import { useMotion } from '@/components/motion/motion-context';
import { Chapter } from '@/components/sections/home/chapter';
import { useT, useTRaw } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { SharedProps } from '@/types';

interface WhyProps {
    chapter?: number;
    eyebrow: string;
    title: string;
    text: string;
    props: { title: string; text: string }[];
}

const ROMAN = ['I', 'II', 'III', 'IV', 'V', 'VI'];

/* Catatan pinggir (marginalia) di kaki setiap kolom. Dekoratif: aria-hidden. */

/** Paraf partner yang tergambar. */
function SignatureNote() {
    const { reduced } = useMotion();
    const t = useT();

    return (
        <div className="flex items-end gap-4">
            <svg viewBox="0 0 160 40" className="h-9 w-32 text-ink-950" fill="none">
                <m.path
                    d="M4 28 C 18 6, 26 34, 38 20 S 58 8, 64 24 S 84 34, 96 16 S 120 12, 126 24 L 154 22"
                    stroke="currentColor"
                    strokeWidth="1.6"
                    strokeLinecap="round"
                    initial={reduced ? false : { pathLength: 0 }}
                    whileInView={{ pathLength: 1 }}
                    viewport={{ once: true, amount: 0.8 }}
                    transition={{ duration: 1.8, ease: 'easeInOut' }}
                />
            </svg>
            <span className="pb-1 font-mono text-[0.65rem] tracking-[0.14em] text-stone-600 uppercase">{t('home.signature')}</span>
        </div>
    );
}

/** Rincian biaya dengan titik penuntun; baris terakhir "Rp0" (atau "$0"). */
function FeeNote() {
    const rows = useTRaw<string[]>('home.fee') ?? [];
    const free = usePage<SharedProps>().props.edition === 'intl' ? '$0' : 'Rp0';

    return (
        <ul className="space-y-1.5 font-mono text-[0.7rem] tracking-[0.02em] text-stone-600">
            {rows.map((r, i) => {
                const last = i === rows.length - 1;

                return (
                    <li key={r} className={cn('flex items-baseline', last && 'font-medium text-ink-950')}>
                        <span>{r}</span>
                        <span className="leader" />
                        <span className="num">{last ? free : '✓'}</span>
                    </li>
                );
            })}
        </ul>
    );
}

/** Jejak waktu: surat masuk Jumat sore, dijawab hari kerja berikutnya. */
function ReplyNote() {
    const lines = useTRaw<string[]>('home.reply') ?? [];

    return (
        <ol className="relative space-y-2 border-l border-ink-950/20 pl-4 font-mono text-[0.7rem] tracking-[0.02em] text-stone-600">
            {lines.map((l, i) => (
                <li key={l} className="relative">
                    <span className={cn('absolute top-[0.45em] -left-[1.32rem] h-2 w-2 rounded-full', i === lines.length - 1 ? 'bg-lime-500 ring-2 ring-ink-950' : 'border border-ink-950/40 bg-paper-100')} />
                    <span className={i === lines.length - 1 ? 'text-ink-950' : undefined}>{l}</span>
                </li>
            ))}
        </ol>
    );
}

/**
 * Mengapa Saka, ditata seperti halaman pembuka laporan tahunan: pernyataan serif besar dengan
 * tanda kutip menggantung, paragraf dua kolom berhuruf awal besar, lalu prinsip kerja dalam kolom
 * bernomor Romawi yang dipisah garis rambut (bukan kartu).
 */
export function Why({ chapter, eyebrow, title, text, props }: WhyProps) {
    const notes = [SignatureNote, FeeNote, ReplyNote];

    return (
        <section id="intro" data-section="intro" className="section relative">
            <div className="container-site">
                <Chapter number={chapter} label={eyebrow} />

                <div className="mt-[clamp(2.5rem,5vw,4.5rem)] grid gap-y-10 lg:grid-cols-12 lg:gap-x-10">
                    <div className="relative lg:col-span-10 lg:col-start-2">
                        <span aria-hidden="true" className="serif-italic absolute top-[-0.08em] -left-[0.5em] hidden text-[clamp(4rem,7vw,7.5rem)] leading-none text-lime-500 lg:block">
                            “
                        </span>
                        <SplitReveal text={title} className="serif-display text-[clamp(2rem,1.2rem+3.2vw,4.4rem)] leading-[1.06] tracking-[-0.03em] text-balance" />
                    </div>
                </div>

                <div className="mt-[clamp(2.5rem,5vw,4.5rem)] grid gap-y-10 lg:grid-cols-12 lg:gap-x-10">
                    <Reveal delay={0.1} className="lg:col-span-7 lg:col-start-6">
                        <p className="drop-cap text-[1.0625rem] leading-[1.75] text-stone-700 md:columns-2 md:gap-10">{text}</p>
                    </Reveal>
                </div>

                <Stagger as="ol" className="mt-[var(--spacing-section-sm)] grid border-t-[1.5px] border-ink-950 md:grid-cols-3">
                    {props.map((v, i) => {
                        const Note = notes[i % notes.length];

                        return (
                            <m.li key={v.title} variants={staggerItem} className={cn('group flex flex-col py-10 md:px-8 md:py-12 lg:px-10', i > 0 && 'border-t hairline md:border-t-0 md:border-l', i === 0 && 'md:pl-0 lg:pl-0', i === props.length - 1 && 'md:pr-0 lg:pr-0')}>
                                <span aria-hidden="true" className="serif-italic text-[clamp(3.5rem,5vw,5rem)] leading-none text-lime-700 transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:-translate-y-1">
                                    {ROMAN[i] ?? i + 1}
                                </span>
                                <h3 className="mt-8 text-heading-md font-semibold tracking-[-0.02em]">{v.title}</h3>
                                <p className="mt-3 max-w-[40ch] text-[var(--site-muted)]">{v.text}</p>
                                <div aria-hidden="true" className="mt-auto pt-10">
                                    <Note />
                                </div>
                            </m.li>
                        );
                    })}
                </Stagger>
            </div>
        </section>
    );
}
