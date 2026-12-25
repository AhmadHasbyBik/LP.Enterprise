<?php

namespace App\Support;

use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\JobOpening;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Support\Collection;

/**
 * Generator JSON-LD (schema.org).
 */
class Schema
{
    public static function organizationId(): string
    {
        return url('/').'#organization';
    }

    public static function organization(): array
    {
        $socials = collect(Settings::get('socials', []))->filter()->values()->all();

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => self::organizationId(),
            'name' => Settings::get('company_name'),
            'alternateName' => Settings::get('brand_name'),
            'url' => url('/'),
            'logo' => asset('images/logo-mark.png'),
            'description' => Settings::t('description'),
            'email' => Settings::get('email'),
            'telephone' => Settings::get('phone'),
            'foundingDate' => (string) Settings::get('founded_year'),
            'sameAs' => $socials ?: null,
            'contactPoint' => array_filter([
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'telephone' => Settings::get('phone'),
                'email' => Settings::get('email'),
                'availableLanguage' => Edition::isIntl() ? ['English', 'Indonesian'] : ['Indonesian', 'English'],
            ]),
        ]);
    }

    /** LocalBusiness per cabang. */
    public static function localBusinesses(): array
    {
        $locale = app()->getLocale();

        return collect(Settings::get('branches', []))->map(fn (array $b, int $i) => array_filter([
            '@context' => 'https://schema.org',
            '@type' => ['LocalBusiness', 'AccountingService'],
            '@id' => url('/').'#branch-'.($i + 1),
            'name' => Settings::get('brand_name').' — '.($b['name'][$locale] ?? $b['name'][config('site.default_locale')] ?? ''),
            'parentOrganization' => ['@id' => self::organizationId()],
            'image' => asset(Edition::pick('images/og-default.jpg', 'images/og-default-en.jpg')),
            'telephone' => $b['phone'] ?? Settings::get('phone'),
            'email' => $b['email'] ?? Settings::get('email'),
            'url' => Localized::route('contact'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $b['address'] ?? null,
                'addressLocality' => $b['city'] ?? null,
                'addressRegion' => $b['province'] ?? null,
                'postalCode' => $b['postal_code'] ?? null,
                'addressCountry' => config('site.country'),
            ],
            'geo' => isset($b['lat'], $b['lng']) ? ['@type' => 'GeoCoordinates', 'latitude' => (float) $b['lat'], 'longitude' => (float) $b['lng']] : null,
            'hasMap' => $b['maps_url'] ?? null,
            'openingHoursSpecification' => [[
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '08:30',
                'closes' => '17:30',
            ]],
        ]))->values()->all();
    }

    public static function breadcrumbs(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($item, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ])->all(),
        ];
    }

    public static function service(Service $service, string $url): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service->title,
            'description' => $service->excerpt,
            'serviceType' => $service->title,
            'url' => $url,
            'provider' => ['@id' => self::organizationId()],
            'areaServed' => ['@type' => 'Country', 'name' => config('site.country_name')],
            'audience' => ['@type' => 'BusinessAudience', 'name' => implode(', ', (array) $service->industries)],
        ];
    }

    /** @param  Collection<int, Faq>|array  $faqs */
    public static function faq(Collection|array $faqs): ?array
    {
        $faqs = collect($faqs);

        if ($faqs->isEmpty()) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => is_array($faq) ? $faq['question'] : $faq->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags(is_array($faq) ? $faq['answer'] : $faq->answer)],
            ])->values()->all(),
        ];
    }

    public static function article(Post $post, string $url, ?string $image): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $post->title,
            'description' => $post->excerpt,
            'image' => $image ? [$image] : null,
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'inLanguage' => app()->getLocale(),
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
            'author' => $post->author ? ['@type' => 'Person', 'name' => $post->author->name, 'jobTitle' => $post->author->position] : ['@id' => self::organizationId()],
            'publisher' => ['@id' => self::organizationId()],
            'articleSection' => $post->category?->name,
            'wordCount' => str_word_count(strip_tags((string) $post->body)),
        ]);
    }

    public static function caseStudy(CaseStudy $case, string $url, ?string $image): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $case->title,
            'description' => $case->summary,
            'image' => $image ? [$image] : null,
            'datePublished' => $case->published_at?->toIso8601String(),
            'dateModified' => $case->updated_at?->toIso8601String(),
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
            'author' => ['@id' => self::organizationId()],
            'publisher' => ['@id' => self::organizationId()],
            'about' => $case->service ? ['@type' => 'Service', 'name' => $case->service->title] : null,
        ]);
    }

    public static function jobPosting(JobOpening $job, string $url): array
    {
        $types = ['full_time' => 'FULL_TIME', 'part_time' => 'PART_TIME', 'contract' => 'CONTRACTOR', 'internship' => 'INTERN'];
        $branch = collect(Settings::get('branches', []))->firstWhere('is_hq', true) ?? [];

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'JobPosting',
            'title' => $job->title,
            'description' => (string) $job->body,
            'datePosted' => ($job->published_at ?? $job->created_at)?->toDateString(),
            'validThrough' => $job->closes_at?->endOfDay()->toIso8601String(),
            'employmentType' => $types[$job->employment_type] ?? 'FULL_TIME',
            'url' => $url,
            'hiringOrganization' => [
                '@type' => 'Organization',
                'name' => Settings::get('company_name'),
                'sameAs' => url('/'),
                'logo' => asset('images/logo-mark.png'),
            ],
            'jobLocation' => [
                '@type' => 'Place',
                'address' => array_filter([
                    '@type' => 'PostalAddress',
                    'streetAddress' => $branch['address'] ?? null,
                    'addressLocality' => $job->location ?: ($branch['city'] ?? null),
                    'addressRegion' => $branch['province'] ?? null,
                    'postalCode' => $branch['postal_code'] ?? null,
                    'addressCountry' => config('site.country'),
                ]),
            ],
            'jobLocationType' => $job->work_mode === 'remote' ? 'TELECOMMUTE' : null,
            'directApply' => true,
        ]);
    }
}
