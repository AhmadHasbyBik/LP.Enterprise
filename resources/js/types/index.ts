export type Locale = 'id' | 'en';

export interface ResponsiveImage {
    src: string;
    srcset: string;
    alt: string;
    width: number | null;
    height: number | null;
    color?: string | null;
}

export interface SeoData {
    title: string;
    description: string;
    canonical: string;
    image: string;
    type: string;
    locale: string;
    siteName: string;
    alternates: { hreflang: string; href: string }[];
    urls: Partial<Record<Locale, string>>;
    noindex: boolean;
    article: Record<string, string | null>;
    breadcrumbs: { name: string; url: string }[];
    jsonLd: Record<string, unknown>[];
}

export interface Branch {
    name: string;
    isHq: boolean;
    address: string;
    city: string;
    province: string;
    postalCode: string;
    phone: string | null;
    email: string | null;
    mapsUrl: string | null;
    lat: number | null;
    lng: number | null;
    hours: string | null;
}

export interface SiteData {
    name: string;
    company: string;
    tagline: string;
    email: string | null;
    phone: string | null;
    hours: string | null;
    whatsapp: { number: string; url: string } | null;
    socials: Record<string, string>;
    branches: Branch[];
    analytics: { ga4: string | null; pixel: string | null };
    appearance: {
        preloader: boolean;
        custom_cursor: boolean;
        smooth_scroll: boolean;
        whatsapp_button: boolean;
        hero_video: string | null;
        hero_poster: string | null;
    };
    cookieBanner: boolean;
    year: number;
}

export interface NavData {
    routes: Record<string, string>;
    contactStore: string;
    primary: { key: string; label: string; href: string }[];
    services: { title: string; icon: string | null; href: string }[];
}

export interface Metric {
    value: number;
    decimals: number;
    prefix: string;
    suffix: string;
    label: string;
}

export interface ServiceCard {
    id: number;
    key: string | null;
    title: string;
    excerpt: string;
    icon: string | null;
    industries: string[];
    url: string;
    image: ResponsiveImage | null;
    deliverables?: string[];
}

export interface Faq {
    id: number;
    question: string;
    answer: string;
}

export interface ServiceDetail extends ServiceCard {
    problem: string;
    approach: string;
    outcome: string;
    deliverables: string[];
    process: { title: string; text: string }[];
    highlights: Metric[];
    faqs: Faq[];
}

export interface Testimonial {
    id: number;
    quote: string;
    name: string;
    role: string;
    company: string | null;
    rating: number;
    photo: ResponsiveImage | null;
}

export interface CaseCard {
    id: number;
    title: string;
    client: string;
    industry: string;
    summary: string;
    year: number | null;
    service: string | null;
    headline: Metric | null;
    url: string;
    image: ResponsiveImage | null;
}

export interface CaseDetail extends CaseCard {
    duration: string;
    challenge: string;
    solution: string;
    body: string;
    results: Metric[];
    gallery: ResponsiveImage[];
    serviceUrl: string | null;
    testimonial: Testimonial | null;
}

export interface TeamMember {
    id: number;
    name: string;
    position: string;
    bio: string;
    credentials: string | null;
    linkedin: string | null;
    initials: string;
    isLeadership: boolean;
    photo: ResponsiveImage | null;
}

export interface ClientItem {
    id: number;
    name: string;
    type: 'client' | 'partner' | 'certification' | 'award';
    description: string | null;
    industry: string | null;
    year: number | null;
    url: string | null;
    logo: ResponsiveImage | null;
}

export interface Category {
    id: number;
    name: string;
    slug: string;
    url: string;
    count?: number;
}

export interface PostCard {
    id: number;
    title: string;
    excerpt: string;
    url: string;
    category: Category | null;
    readingTime: number;
    date: string | null;
    dateLabel: string | null;
    author: string | null;
    image: ResponsiveImage | null;
    featured: boolean;
}

export interface PostDetail extends PostCard {
    body: string;
    toc: { id: string; text: string; level: number }[];
    authorDetail: TeamMember | null;
}

export interface JobCard {
    id: number;
    title: string;
    department: string;
    location: string | null;
    type: string;
    mode: string;
    summary: string;
    closesAt: string | null;
    url: string;
}

export interface JobDetail extends JobCard {
    body: string;
    salary: string | null;
    isOpen: boolean;
    applyUrl: string;
}

export interface PageData<C = Record<string, any>> {
    title: string;
    subtitle: string;
    body: string | null;
    content: C;
    image: ResponsiveImage | null;
}

export interface SharedProps {
    locale: Locale;
    defaultLocale: Locale;
    /** Edisi situs (SITE_EDITION): 'id' = Indonesia, 'intl' = internasional. */
    edition: 'id' | 'intl';
    site: SiteData;
    nav: NavData;
    t: Record<string, any>;
    flash: { success: string | null; leadSubmitted: boolean; applied: boolean };
    seo: SeoData;
    errors: Record<string, string>;
    [key: string]: unknown;
}
