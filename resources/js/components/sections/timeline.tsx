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
            <span aria-hidden="true" className="absolute top-0 bottom-0 left-[0.4375rem] w-px bg-[var(--site-line)] md:left-1/2">
                <span ref={line} className="block h-full w-full origin-top bg-vermilion-500" />
            </span>
            {items.map((m, i) => (
                <li key={m.year + m.title} data-milestone className="relative grid gap-4 pb-16 pl-10 md:grid-cols-2 md:gap-16 md:pl-0">
                    <span data-dot aria-hidden="true" className="absolute top-3 left-0 h-[0.9375rem] w-[0.9375rem] rounded-full border-2 border-vermilion-500 bg-[var(--site-bg)] md:left-1/2 md:-translate-x-1/2" />
                    <div className={i % 2 === 0 ? 'md:text-right' : 'md:order-last'}>
                        <p data-reveal className="num text-[clamp(2.5rem,6vw,5rem)] leading-none text-[var(--site-accent)]">
                            {m.year}
                        </p>
                    </div>
                    <div className={i % 2 === 0 ? '' : 'md:text-right'}>
                        <h3 data-reveal className="text-heading-md font-medium">
                            {m.title}
                        </h3>
                        <p data-reveal className={`mt-3 max-w-[44ch] text-[var(--site-muted)] ${i % 2 === 0 ? '' : 'md:ml-auto'}`}>
                            {m.text}
                        </p>
                    </div>
                </li>
            ))}
        </ol>
    );
}
