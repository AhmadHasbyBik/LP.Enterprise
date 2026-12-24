import type { CSSProperties } from 'react';
import { GenerativeArt } from '@/components/art/generative-art';
import type { ResponsiveImage } from '@/types';
import { cn } from '@/lib/utils';

interface PictureProps {
    image: ResponsiveImage | null | undefined;
    sizes?: string;
    className?: string;
    imgClassName?: string;
    priority?: boolean;
    seed?: number;
    alt?: string;
    style?: CSSProperties;
}

/** Gambar responsif (srcset WebP + lazy). Tanpa gambar → seni generatif bermerek. */
export function Picture({ image, sizes = '100vw', className, imgClassName, priority = false, seed = 1, alt, style }: PictureProps) {
    if (!image) {
        return (
            <div className={cn('relative overflow-hidden', className)} style={style}>
                <GenerativeArt seed={seed} label={alt} />
            </div>
        );
    }

    return (
        <div className={cn('relative overflow-hidden bg-paper-200', className)} style={style}>
            <img
                src={image.src}
                srcSet={image.srcset || undefined}
                sizes={sizes}
                alt={alt ?? image.alt}
                width={image.width ?? undefined}
                height={image.height ?? undefined}
                loading={priority ? 'eager' : 'lazy'}
                fetchPriority={priority ? 'high' : 'auto'}
                decoding="async"
                className={cn('h-full w-full object-cover', imgClassName)}
            />
        </div>
    );
}
