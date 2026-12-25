import { m } from 'framer-motion';
import type { ElementType, ReactNode } from 'react';
import { useMotion } from '@/components/motion/motion-context';
import { ease } from '@/lib/motion';
import { cn } from '@/lib/utils';

interface SplitRevealProps {
    /** Baris yang ditentukan manual (headline kinetik) atau teks biasa (dipecah per kata). */
    lines?: string[];
    text?: string;
    as?: ElementType;
    className?: string;
    lineClassName?: string;
    /** Kelas tambahan khusus baris terakhir (mis. baris bertakuk di headline editorial). */
    lastLineClassName?: string;
    delay?: number;
    /** 'intro' = menunggu preloader; 'view' = saat masuk viewport. */
    trigger?: 'intro' | 'view';
    /** Kata yang diberi aksen (italic). */
    emphasis?: string[];
    /** 'last' = hanya kemunculan terakhir kata penekanan yang diberi aksen. */
    emphasisMode?: 'all' | 'last';
    id?: string;
}

/**
 * Split-text reveal per baris & kata: setiap kata naik dari balik garis (overflow mask).
 * Teks lengkap tetap tersedia untuk pembaca layar (aria-label), potongan disembunyikan.
 */
export function SplitReveal({ lines, text, as: Tag = 'h2', className, lineClassName, lastLineClassName, delay = 0, trigger = 'view', emphasis = [], emphasisMode = 'all', id }: SplitRevealProps) {
    const { reduced, introReady } = useMotion();
    const content = lines ?? (text ? [text] : []);
    const full = content.join(' ');
    const matches = (w: string) => emphasis.some((e) => w.toLowerCase().replace(/[.,:;!?]/g, '') === e.toLowerCase().replace(/[.,:;!?]/g, ''));
    const flat = content.flatMap((line) => line.split(/\s+/).filter(Boolean));
    const lastMatch = flat.map(matches).lastIndexOf(true);
    const isEmphasis = (w: string, i: number) => (emphasisMode === 'last' ? i === lastMatch : matches(w));
    const animate = trigger === 'intro' ? (introReady ? 'show' : 'hidden') : undefined;
    let wordIndex = 0;

    const renderWord = (word: string, li: number, wi: number): ReactNode => {
        const i = wordIndex++;
        const isEm = isEmphasis(word, i);

        return (
            <span key={`${li}-${wi}`} className="inline-block overflow-hidden pb-[0.12em] -mb-[0.12em] align-top">
                <m.span
                    className={cn('inline-block will-change-transform', isEm && 'em-accent')}
                    variants={{
                        hidden: { y: '115%', rotate: 4 },
                        show: { y: '0%', rotate: 0, transition: { duration: 1.1, ease: ease.out, delay: delay + li * 0.12 + i * 0.045 } },
                    }}
                >
                    {word}
                </m.span>
                {' '}
            </span>
        );
    };

    if (reduced) {
        // Tanpa animasi, tetapi kata penekanan tetap diberi aksen.
        let idx = 0;

        return (
            <Tag id={id} className={className}>
                {content.map((line, li) => (
                    <span key={li} className={cn('block', lineClassName, li === content.length - 1 && lastLineClassName)}>
                        {emphasis.length === 0
                            ? line
                            : line
                                  .split(/\s+/)
                                  .filter(Boolean)
                                  .map((w, wi) => (
                                      <span key={wi}>
                                          {isEmphasis(w, idx++) ? <span className="em-accent">{w}</span> : w}{' '}
                                      </span>
                                  ))}
                    </span>
                ))}
            </Tag>
        );
    }

    return (
        <Tag id={id} className={className} aria-label={full}>
            <m.span
                aria-hidden="true"
                className="block"
                initial="hidden"
                animate={animate}
                whileInView={trigger === 'view' ? 'show' : undefined}
                viewport={{ once: true, margin: '0px 0px -12% 0px' }}
            >
                {content.map((line, li) => (
                    <span key={li} className={cn('block', lineClassName, li === content.length - 1 && lastLineClassName)}>
                        {line.split(/\s+/).filter(Boolean).map((w, wi) => renderWord(w, li, wi))}
                    </span>
                ))}
            </m.span>
        </Tag>
    );
}
