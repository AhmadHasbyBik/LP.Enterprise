import { Head, usePage } from '@inertiajs/react';
import type { SharedProps } from '@/types';

/** Meta SEO dikelola ulang saat navigasi SPA (kunci sama dengan Blade → tanpa duplikasi). */
export function Seo() {
    const { seo } = usePage<SharedProps>().props;

    if (!seo) {
        return null;
    }

    const robots = seo.noindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1';

    return (
        <Head>
            <title>{seo.title}</title>
            <meta head-key="description" name="description" content={seo.description} />
            <meta head-key="robots" name="robots" content={robots} />
            {seo.canonical && <link head-key="canonical" rel="canonical" href={seo.canonical} />}
            {seo.alternates.map((a) => (
                <link key={a.hreflang} head-key={`alt-${a.hreflang}`} rel="alternate" hrefLang={a.hreflang} href={a.href} />
            ))}
            <meta head-key="og:type" property="og:type" content={seo.type} />
            <meta head-key="og:site_name" property="og:site_name" content={seo.siteName} />
            <meta head-key="og:title" property="og:title" content={seo.title} />
            <meta head-key="og:description" property="og:description" content={seo.description} />
            <meta head-key="og:url" property="og:url" content={seo.canonical} />
            <meta head-key="og:locale" property="og:locale" content={seo.locale} />
            {seo.image && <meta head-key="og:image" property="og:image" content={seo.image} />}
            {seo.image && <meta head-key="og:image:width" property="og:image:width" content="1200" />}
            {seo.image && <meta head-key="og:image:height" property="og:image:height" content="630" />}
            {seo.article?.publishedTime && <meta head-key="article:published_time" property="article:published_time" content={seo.article.publishedTime} />}
            <meta head-key="twitter:card" name="twitter:card" content="summary_large_image" />
            <meta head-key="twitter:title" name="twitter:title" content={seo.title} />
            <meta head-key="twitter:description" name="twitter:description" content={seo.description} />
            {seo.image && <meta head-key="twitter:image" name="twitter:image" content={seo.image} />}
            {seo.jsonLd.map((schema, i) => (
                <script key={i} head-key={`jsonld-${i}`} type="application/ld+json" dangerouslySetInnerHTML={{ __html: JSON.stringify(schema).replace(/</g, '\\u003c') }} />
            ))}
        </Head>
    );
}
