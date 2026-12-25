import { useEffect, useRef } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { useT } from '@/lib/i18n';
import { loadGsap } from '@/lib/gsap';

interface Milestone {
    year: string;
    title: string;
    text: string;
}

/**
 * Perjalanan sebagai buku besar: kolom tahun berangka serif, peristiwa, dan catatan, dipisah garis rambut,
 * dibuka garis tebal dan ditutup garis ganda. Garis lime di tepi kolom tahun tergambar mengikuti scroll (GSAP scrub).
 */
export function Timeline({ items }: { items: Milestone[] }) {
    const { reduced } = useMotion();
    const t = useT();
    const root = useRef<HTMLDivElement>(null);
    const line = useRef<HTMLSpanElement>(null);

    useEffect(() => {
        if (reduced || !root.current) {
            return;
        }

        let ctx: { revert: () => void } | undefined;
        let cancelled = false;

        void loadGsap().then(({ gsap }) => {
            if (cancelled || !root.current) {
                return;
            }

            ctx = gsap.context(() => {
                gsap.fromTo(line.current, { scaleY: 0 }, { scaleY: 1, ease: 'none', scrollTrigger: { trigger: root.current, start: 'top 70%', end: 'bottom 60%', scrub: 0.5 } });

                gsap.utils.toArray<HTMLElement>('[data-milestone]').forEach((el) => {
                    gsap.from(el.querySelectorAll('[data-reveal]'), { y: 28, opacity: 0, stagger: 0.07, duration: 0.9, ease: 'expo.out', scrollTrigger: { trigger: el, start: 'top 82%' } });
                });
            }, root);
        });

        return () => {
            cancelled = true;
            ctx?.revert();
        };
    }, [reduced]);

    return (
        <div ref={root}>
            <div aria-hidden="true" className="hidden grid-cols-[11rem_minmax(0,5fr)_minmax(0,6fr)] gap-x-10 pb-3 md:grid">
                <span className="eyebrow">{t('common.year')}</span>
                <span className="eyebrow">{t('editorial.about.event')}</span>
                <span className="eyebrow">{t('editorial.about.note')}</span>
            </div>
            <div className="relative border-t-[1.5px] border-ink-950">
                <span aria-hidden="true" className="absolute top-0 bottom-0 left-0 w-[2px] bg-[var(--site-line)]">
                    <span ref={line} className="block h-full w-full origin-top bg-lime-500" />
                </span>
                <ol>
                    {items.map((m) => (
                        <li key={m.year + m.title} data-milestone className="group grid gap-x-10 gap-y-3 border-b hairline py-8 pl-6 transition-colors duration-500 hover:bg-paper-50/70 md:grid-cols-[11rem_minmax(0,5fr)_minmax(0,6fr)] md:py-10 md:pl-8">
                            <p data-reveal className="figure text-[clamp(2.6rem,1.8rem+2.4vw,4.25rem)] leading-[0.9] text-ink-950">
                                {m.year}
                            </p>
                            <h3 data-reveal className="serif-display self-end text-[clamp(1.45rem,1.2rem+0.8vw,2rem)] leading-[1.1] tracking-[-0.025em] md:self-start md:pt-1">
                                {m.title}
                            </h3>
                            <p data-reveal className="max-w-[52ch] text-[var(--site-muted)] md:pt-1.5">
                                {m.text}
                            </p>
                        </li>
                    ))}
                </ol>
            </div>
            <span aria-hidden="true" className="rule-double mt-px block text-ink-950/60" />
        </div>
    );
}
