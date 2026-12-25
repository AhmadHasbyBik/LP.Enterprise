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
    delay?: number;
    /** 'intro' = menunggu preloader; 'view' = saat masuk viewport. */
    trigger?: 'intro' | 'view';
    /** Kata yang diberi aksen (sorot kuning kargo); hanya kemunculan terakhirnya yang disorot. */
    emphasis?: string[];
    id?: string;
}

/**
 * Split-text reveal per baris & kata: setiap kata naik dari balik garis (overflow mask).
 * Teks lengkap tetap tersedia untuk pembaca layar (aria-label), potongan disembunyikan.
 */
export function SplitReveal({ lines, text, as: Tag = 'h2', className, lineClassName, delay = 0, trigger = 'view', emphasis = [], id }: SplitRevealProps) {
    const { reduced, introReady } = useMotion();
    const content = lines ?? (text ? [text] : []);
    const full = content.join(' ');
    const animate = trigger === 'intro' ? (introReady ? 'show' : 'hidden') : undefined;
    const norm = (w: string) => w.toLowerCase().replace(/[.,]/g, '');
    const allWords = content.flatMap((line) => line.split(/\s+/).filter(Boolean));
    const emIndex = allWords.map(norm).findLastIndex((w) => emphasis.some((e) => w === e.toLowerCase()));
    let wordIndex = 0;

    const renderWord = (word: string, li: number, wi: number): ReactNode => {
        const i = wordIndex++;
        const isEm = i === emIndex;

        return (
            <span key={`${li}-${wi}`} className="inline-block overflow-hidden pb-[0.12em] -mb-[0.12em] align-top">
                <m.span
                    className={cn('inline-block will-change-transform', isEm && 'hl')}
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
        return (
            <Tag id={id} className={className}>
                {content.map((line, li) => (
                    <span key={li} className={cn('block', lineClassName)}>
                        {line}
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
                    <span key={li} className={cn('block', lineClassName)}>
                        {line.split(/\s+/).filter(Boolean).map((w, wi) => renderWord(w, li, wi))}
                    </span>
                ))}
            </m.span>
        </Tag>
    );
}
