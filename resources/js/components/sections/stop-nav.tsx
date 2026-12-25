import { useEffect, useState } from 'react';
import { scrollToTarget } from '@/lib/smooth-scroll';
import { cn } from '@/lib/utils';

/**
 * Navigasi titik henti yang menempel di bawah header: setiap section adalah satu "stop" rute,
 * stop aktif menyala kuning dan stop yang sudah dilewati terisi ungu.
 */
export function StopNav({ items, label }: { items: { id: string; label: string }[]; label: string }) {
    const [active, setActive] = useState(items[0]?.id ?? '');

    useEffect(() => {
        let raf = 0;
        const update = () => {
            raf = 0;
            const line = window.innerHeight * 0.4;
            let current = items[0]?.id ?? '';

            for (const it of items) {
                const el = document.getElementById(it.id);

                if (el && el.getBoundingClientRect().top <= line) {
                    current = it.id;
                }
            }

            setActive(current);
        };
        const onScroll = () => {
            if (!raf) {
                raf = window.requestAnimationFrame(update);
            }
        };
        update();
        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll);

        return () => {
            window.cancelAnimationFrame(raf);
            window.removeEventListener('scroll', onScroll);
            window.removeEventListener('resize', onScroll);
        };
    }, [items]);

    const idx = items.findIndex((i) => i.id === active);

    return (
        <div className="pointer-events-none sticky top-[calc(var(--header-h)+0.5rem)] z-30 flex justify-center px-[var(--spacing-gutter)]">
            <nav aria-label={label} className="pointer-events-auto max-w-full overflow-x-auto rounded-full bg-ink-950/90 p-1.5 text-paper-100 shadow-e3 ring-1 ring-paper-100/10 backdrop-blur-xl rail">
                <ol className="flex items-center">
                    {items.map((it, i) => {
                        const on = it.id === active;
                        const done = i < idx;

                        return (
                            <li key={it.id} className="flex shrink-0 items-center">
                                {i > 0 && <span aria-hidden="true" className={cn('h-px w-3 sm:w-5', done || on ? 'bg-violet-400' : 'bg-paper-100/20')} />}
                                <a
                                    href={`#${it.id}`}
                                    onClick={(e) => {
                                        e.preventDefault();
                                        scrollToTarget(`#${it.id}`);
                                        history.replaceState(null, '', `#${it.id}`);
                                    }}
                                    aria-current={on ? 'location' : undefined}
                                    className={cn('flex h-9 items-center gap-2 rounded-full px-3 text-[0.8rem] whitespace-nowrap transition-colors duration-300', on ? 'bg-paper-100 text-ink-950' : 'text-paper-100/70 hover:text-paper-50')}
                                >
                                    <span aria-hidden="true" className={cn('h-2 w-2 shrink-0 rounded-full', on ? 'bg-cargo-400 ring-2 ring-ink-950/80' : done ? 'bg-violet-400' : 'ring-[1.5px] ring-paper-100/40')} />
                                    {it.label}
                                </a>
                            </li>
                        );
                    })}
                </ol>
            </nav>
        </div>
    );
}
