import { Link, usePage } from '@inertiajs/react';
import { ArrowUp, ArrowUpRight } from 'lucide-react';
import { Logo } from '@/components/ui/logo';
import { useT } from '@/lib/i18n';
import { scrollToTop } from '@/lib/smooth-scroll';
import type { SharedProps } from '@/types';

const socialLabels: Record<string, string> = { linkedin: 'LinkedIn', instagram: 'Instagram', youtube: 'YouTube', x: 'X', facebook: 'Facebook' };

export function Footer() {
    const { nav, site } = usePage<SharedProps>().props;
    const t = useT();

    return (
        <footer data-tone="dark" data-section="footer" className="grain relative overflow-hidden bg-ink-950 text-paper-100">
            <div className="container-site relative z-[2] pt-[var(--spacing-section-sm)]">
                <div className="flex flex-col gap-6 border-b border-paper-100/12 pb-12 md:flex-row md:items-end md:justify-between">
                    <div>
                        <Logo className="text-paper-100" />
                        {site.tagline && <p className="mt-5 max-w-[32ch] text-body-lg text-paper-100/70">{site.tagline}</p>}
                    </div>
                    <div className="flex flex-wrap items-center gap-x-6 gap-y-3 text-sm">
                        <Link href={nav.routes.contact} className="link-underline font-medium" data-cta-location="footer">
                            {t('nav.cta')} ↗
                        </Link>
                        {site.whatsapp && (
                            <a href={site.whatsapp.url} target="_blank" rel="noopener noreferrer" className="link-underline text-paper-100/80" data-cta-location="footer">
                                WhatsApp ↗
                            </a>
                        )}
                    </div>
                </div>

                <div className="grid-12 gap-y-10 py-16 text-sm">
                    <div className="col-span-4 md:col-span-3">
                        <p className="eyebrow mb-5">{t('footer.explore')}</p>
                        <ul className="space-y-2.5">
                            {[...nav.primary, { key: 'contact', label: t('nav.contact'), href: nav.routes.contact }].map((item) => (
                                <li key={item.key}>
                                    <Link href={item.href} className="link-underline text-paper-100/85 hover:text-paper-100">
                                        {item.label}
                                    </Link>
                                </li>
                            ))}
                        </ul>
                    </div>
                    <div className="col-span-4 md:col-span-3">
                        <p className="eyebrow mb-5">{t('footer.services')}</p>
                        <ul className="space-y-2.5">
                            {nav.services.map((s) => (
                                <li key={s.href}>
                                    <Link href={s.href} className="link-underline text-paper-100/85 hover:text-paper-100">
                                        {s.title}
                                    </Link>
                                </li>
                            ))}
                        </ul>
                    </div>
                    <div className="col-span-4 md:col-span-3">
                        <p className="eyebrow mb-5">{t('footer.offices')}</p>
                        <ul className="space-y-5">
                            {site.branches.map((b) => (
                                <li key={b.name}>
                                    <p className="font-medium">{b.name}</p>
                                    <p className="mt-1 text-paper-100/70 not-italic">
                                        {b.address}, {b.city}
                                    </p>
                                </li>
                            ))}
                        </ul>
                    </div>
                    <div className="col-span-4 md:col-span-3">
                        <p className="eyebrow mb-5">{t('footer.contact')}</p>
                        <ul className="space-y-2.5">
                            {site.phone && (
                                <li>
                                    <a href={`tel:${site.phone.replace(/[^\d+]/g, '')}`} className="link-underline text-paper-100/85" data-cta-location="footer">
                                        {site.phone}
                                    </a>
                                </li>
                            )}
                            {site.email && (
                                <li>
                                    <a href={`mailto:${site.email}`} className="link-underline text-paper-100/85" data-cta-location="footer">
                                        {site.email}
                                    </a>
                                </li>
                            )}
                            {site.hours && <li className="text-paper-100/60">{site.hours}</li>}
                        </ul>
                        {Object.keys(site.socials).length > 0 && (
                            <>
                                <p className="eyebrow mt-8 mb-4">{t('footer.follow')}</p>
                                <ul className="flex flex-wrap gap-x-4 gap-y-2">
                                    {Object.entries(site.socials).map(([k, href]) => (
                                        <li key={k}>
                                            <a href={href} target="_blank" rel="noopener noreferrer" className="group inline-flex items-center gap-1 text-paper-100/85 hover:text-paper-100">
                                                {socialLabels[k] ?? k}
                                                <ArrowUpRight className="h-3 w-3 opacity-60 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5" aria-hidden="true" />
                                                <span className="sr-only">{t('a11y.external')}</span>
                                            </a>
                                        </li>
                                    ))}
                                </ul>
                            </>
                        )}
                    </div>
                </div>

                <div className="flex flex-col gap-4 border-t border-paper-100/12 py-8 text-xs text-paper-100/60 md:flex-row md:items-center md:justify-between">
                    <p>
                        © {site.year} {site.company.replace(/\.$/, '')}. {t('footer.rights')}
                    </p>
                    <div className="flex items-center gap-6">
                        <Link href={nav.routes.privacy} className="link-underline">
                            {t('nav.privacy')}
                        </Link>
                        <button type="button" onClick={() => scrollToTop(false)} className="group inline-flex items-center gap-2 hover:text-paper-100">
                            {t('footer.back_top')}
                            <ArrowUp className="h-3.5 w-3.5 transition-transform group-hover:-translate-y-0.5" aria-hidden="true" />
                        </button>
                    </div>
                </div>
            </div>

            <div aria-hidden="true" className="pointer-events-none relative z-[1] -mb-[0.18em] select-none overflow-hidden text-center">
                <Logo withWordmark={false} className="sr-only" />
                <span
                    className="display block bg-gradient-to-b from-steel-500/45 via-steel-700/20 to-transparent bg-clip-text text-[22vw] leading-[0.82] tracking-[-0.01em] text-transparent uppercase"
                    style={{ WebkitTextStroke: '1px rgb(243 244 246 / 0.12)', fontStretch: '72%', fontWeight: 800 }}
                >
                    Rangka
                </span>
            </div>
        </footer>
    );
}
