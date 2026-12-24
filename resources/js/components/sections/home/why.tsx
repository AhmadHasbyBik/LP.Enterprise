import { m, useScroll, useTransform } from 'framer-motion';
import type { MotionValue } from 'framer-motion';
import { useRef } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { Reveal, Stagger, staggerItem } from '@/components/motion/reveal';
import { useTRaw } from '@/lib/i18n';
import { cn } from '@/lib/utils';

interface WhyProps {
    eyebrow: string;
    title: string;
    text: string;
    props: { title: string; text: string }[];
}

function Word({ word, progress, range }: { word: string; progress: MotionValue<number>; range: [number, number] }) {
    const opacity = useTransform(progress, range, [0.16, 1]);

    return (
        <m.span style={{ opacity }} className="inline">
            {word}{' '}
        </m.span>
    );
}

/** Kalimat besar yang "menyala" kata demi kata mengikuti posisi gulir (hanya opacity: murah & halus). */
function ScrollText({ text, className }: { text: string; className?: string }) {
    const { reduced } = useMotion();
    const ref = useRef<HTMLParagraphElement>(null);
    const { scrollYProgress } = useScroll({ target: ref, offset: ['start 85%', 'end 45%'] });
    const words = text.split(' ');

    if (reduced) {
        return <p className={className}>{text}</p>;
    }

    return (
        <p ref={ref} className={className}>
            <span className="sr-only">{text}</span>
            <span aria-hidden="true">
                {words.map((w, i) => (
                    <Word key={i} word={w} progress={scrollYProgress} range={[i / words.length, Math.min(1, (i + 1.5) / words.length)]} />
                ))}
            </span>
        </p>
    );
}

/* Visual kecil di setiap kartu (dekoratif). */

/** Partner turun tangan: dokumen dengan paraf yang tergambar dan cap inisial partner. */
function SignatureVisual() {
    const { reduced } = useMotion();

    return (
        <div className="relative flex h-32 items-center justify-center">
            <div className="relative h-full w-[72%] rounded-[var(--radius-md)] bg-paper-50 p-4 shadow-e2 ring-1 ring-ink-950/[0.06]">
                {[92, 78, 86, 54].map((w, i) => (
                    <span key={i} className="mb-2 block h-1.5 rounded-full bg-ink-950/10" style={{ width: `${w}%` }} />
                ))}
                <svg viewBox="0 0 160 40" className="absolute right-4 bottom-2 h-9 w-32 text-saka-700" fill="none">
                    <m.path
                        d="M4 28 C 18 6, 26 34, 38 20 S 58 8, 64 24 S 84 34, 96 16 S 120 12, 126 24 L 154 22"
                        stroke="currentColor"
                        strokeWidth="2"
                        strokeLinecap="round"
                        initial={reduced ? false : { pathLength: 0 }}
                        whileInView={{ pathLength: 1 }}
                        viewport={{ once: true, amount: 0.8 }}
                        transition={{ duration: 1.6, ease: 'easeInOut' }}
                    />
                </svg>
            </div>
            <span className="absolute top-1 right-[8%] grid h-12 w-12 rotate-[-8deg] place-items-center rounded-full border-2 border-vermilion-600 font-mono text-[0.7rem] font-medium text-vermilion-600">
                AP
            </span>
        </div>
    );
}

/** Biaya tetap: rincian biaya yang terkunci, tambahan Rp0. */
function FeeVisual() {
    const rows = useTRaw<string[]>('home.fee') ?? [];

    return (
        <ul className="flex h-32 flex-col justify-center gap-2.5 text-[0.8rem]">
            {rows.map((r, i) => {
                const last = i === rows.length - 1;

                return (
                    <li key={r} className="flex items-baseline gap-2">
                        <span className={last ? 'font-medium text-paper-50' : 'text-paper-100/70'}>{r}</span>
                        <span className="mb-1 flex-1 border-b border-dashed border-paper-100/25" />
                        <span className={cn('num text-xs', last ? 'rounded-full bg-vermilion-400 px-2 py-0.5 text-ink-950' : 'text-paper-100/80')}>{last ? 'Rp0' : '✓'}</span>
                    </li>
                );
            })}
        </ul>
    );
}

/** Respons 1×24 jam: surat masuk Jumat sore, dijawab hari kerja berikutnya. */
function ReplyVisual() {
    const lines = useTRaw<string[]>('home.reply') ?? [];

    return (
        <div className="flex h-32 flex-col justify-center gap-2.5 text-[0.78rem]">
            {lines[0] && <span className="max-w-[80%] self-start rounded-[var(--radius-md)] rounded-bl-[3px] bg-paper-50 px-3 py-2 text-stone-700 shadow-e1 ring-1 ring-ink-950/[0.06]">{lines[0]}</span>}
            {lines[1] && <span className="max-w-[80%] self-end rounded-[var(--radius-md)] rounded-br-[3px] bg-saka-700 px-3 py-2 text-paper-50 shadow-e1">{lines[1]}</span>}
            <span className="num self-center rounded-full bg-ink-950 px-3 py-1 text-[0.68rem] text-vermilion-300">≤ 24 h</span>
        </div>
    );
}

export function Why({ eyebrow, title, text, props }: WhyProps) {
    const visuals = [SignatureVisual, FeeVisual, ReplyVisual];

    return (
        <section id="intro" data-section="intro" className="section relative">
            <div className="container-site">
                <div className="grid gap-y-10 lg:grid-cols-12">
                    <div className="lg:col-span-3">
                        <p className="eyebrow eyebrow-dot">{eyebrow}</p>
                    </div>
                    <div className="lg:col-span-9">
                        <ScrollText text={title} className="display text-display-lg" />
                        <Reveal delay={0.1}>
                            <p className="mt-10 max-w-[60ch] text-body-lg text-[var(--site-muted)]">{text}</p>
                        </Reveal>
                    </div>
                </div>

                <Stagger className="mt-[var(--spacing-section-sm)] grid gap-4 md:grid-cols-3 md:gap-5">
                    {props.map((v, i) => {
                        const Visual = visuals[i % visuals.length];
                        const green = i === 1;

                        return (
                            <m.article
                                key={v.title}
                                variants={staggerItem}
                                data-tone={green ? 'green' : undefined}
                                className={cn(
                                    'group relative flex flex-col overflow-hidden rounded-[var(--radius-2xl)] p-7 transition-[transform,box-shadow] duration-500 ease-[var(--ease-saka-out)] hover:-translate-y-1 md:p-8',
                                    green ? 'bg-saka-700 text-paper-50 shadow-[0_30px_60px_-30px_rgb(22_69_54/0.6)]' : 'bg-paper-50 shadow-e1 ring-1 ring-ink-950/[0.06] hover:shadow-e3',
                                )}
                            >
                                <div className={cn('rounded-[var(--radius-xl)] p-5', green ? 'bg-saka-800/60 ring-1 ring-paper-100/10' : 'bg-paper-100 text-ink-950')}>
                                    <Visual />
                                </div>
                                <span className={cn('num mt-8 text-xs', green ? 'text-vermilion-300' : 'text-saka-600')}>
                                    {String(i + 1).padStart(2, '0')} / {String(props.length).padStart(2, '0')}
                                </span>
                                <h3 className="display mt-3 text-heading-lg">
                                    {v.title}
                                </h3>
                                <p className={cn('mt-3', green ? 'text-saka-100' : 'text-[var(--site-muted)]')}>{v.text}</p>
                            </m.article>
                        );
                    })}
                </Stagger>
            </div>
        </section>
    );
}
