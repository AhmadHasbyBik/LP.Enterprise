import { useEffect, useRef } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { loadGsap } from '@/lib/gsap';

interface Milestone {
    year: string;
    title: string;
    text: string;
}

/** Timeline milestone: garis tergambar mengikuti scroll, titik & isi muncul bergantian (GSAP scrub). */
export function Timeline({ items }: { items: Milestone[] }) {
    const { reduced } = useMotion();
    const root = useRef<HTMLOListElement>(null);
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
                    gsap.from(el.querySelectorAll('[data-reveal]'), {
                        y: 40,
                        opacity: 0,
                        stagger: 0.08,
                        duration: 1,
                        scrollTrigger: { trigger: el, start: 'top 78%' },
                    });
                    gsap.from(el.querySelector('[data-dot]'), { scale: 0, duration: 0.6, ease: 'back.out(2)', scrollTrigger: { trigger: el, start: 'top 70%' } });
                });
            }, root);
        });

        return () => {
            cancelled = true;
            ctx?.revert();
        };
    }, [reduced]);

    return (
        <ol ref={root} className="relative">
            {/* Jalur rute: trek putus-putus, isi bergradasi ungu→kuning yang tergambar mengikuti gulir */}
            <span aria-hidden="true" className="absolute top-2 bottom-2 left-[1.125rem] w-[3px] rounded-full [background-image:linear-gradient(to_bottom,var(--site-line)_55%,transparent_55%)] [background-size:3px_12px] md:left-1/2 md:-translate-x-1/2">
                <span ref={line} className="block h-full w-full origin-top rounded-full bg-gradient-to-b from-violet-500 via-violet-400 to-cargo-400" />
            </span>
            {items.map((m, i) => {
                const last = i === items.length - 1;

                return (
                    <li key={m.year + m.title} data-milestone className="relative grid gap-4 pb-12 pl-14 last:pb-0 md:grid-cols-2 md:gap-20 md:pb-16 md:pl-0">
                        <span
                            data-dot
                            aria-hidden="true"
                            className={`absolute top-1 left-0 grid h-9 w-9 place-items-center rounded-full ring-[5px] ring-[var(--site-bg)] md:left-1/2 md:-translate-x-1/2 ${last ? 'bg-cargo-400 shadow-[0_0_0_10px_rgb(255_202_31/0.14)]' : 'bg-violet-600 shadow-[0_10px_30px_-8px_rgb(114_70_232/0.8)]'}`}
                        >
                            <span className={`h-2.5 w-2.5 rounded-full ${last ? 'bg-ink-950' : 'bg-paper-50'}`} />
                        </span>
                        <div className={i % 2 === 0 ? 'md:text-right' : 'md:order-last'}>
                            <p data-reveal className="num pt-0.5 text-[clamp(2.25rem,5vw,4.25rem)] leading-none text-[var(--site-accent)]">
                                {m.year}
                            </p>
                        </div>
                        <div className={i % 2 === 0 ? '' : 'md:flex md:justify-end'}>
                            <div data-reveal className="rounded-[var(--radius-xl)] bg-paper-50 p-6 text-left shadow-e2 ring-1 ring-ink-950/[0.06] md:max-w-[30rem] md:p-7">
                                <h3 className="font-display text-heading-md font-semibold tracking-tight text-ink-950" style={{ fontStretch: '92%' }}>
                                    {m.title}
                                </h3>
                                <p className="mt-3 text-stone-600">{m.text}</p>
                            </div>
                        </div>
                    </li>
                );
            })}
        </ol>
    );
}
