<?php

namespace App\Support;

use App\Models\CaseStudy;
use App\Models\Client;
use App\Models\Faq;
use App\Models\JobOpening;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Support\Str;

/**
 * Serialisasi model → props React (bahasa aktif).
 */
class Present
{
    public static function serviceCard(Service $s): array
    {
        return [
            'id' => $s->id,
            'key' => $s->key,
            'title' => $s->title,
            'excerpt' => $s->excerpt,
            'icon' => $s->icon,
            'industries' => array_values((array) $s->industries),
            'url' => Localized::route('services.show', ['slug' => $s->slugFor()]),
            'image' => $s->image('cover'),
        ];
    }

    public static function service(Service $s): array
    {
        return [
            ...self::serviceCard($s),
            'problem' => $s->problem,
            'approach' => $s->approach,
            'outcome' => $s->outcome,
            'deliverables' => array_values((array) $s->deliverables),
            'process' => array_values((array) $s->process),
            'highlights' => collect($s->highlights ?? [])->map(fn ($h) => [
                'value' => (float) ($h['value'] ?? 0),
                'decimals' => (int) ($h['decimals'] ?? 0),
                'prefix' => CaseStudy::pick($h['prefix'] ?? '', app()->getLocale()),
                'suffix' => CaseStudy::pick($h['suffix'] ?? '', app()->getLocale()),
                'label' => CaseStudy::pick($h['label'] ?? '', app()->getLocale()),
            ])->all(),
            'faqs' => $s->faqs->where('is_visible', true)->map(fn (Faq $f) => self::faq($f))->values()->all(),
        ];
    }

    public static function caseCard(CaseStudy $c): array
    {
        $results = $c->resultsFor();

        return [
            'id' => $c->id,
            'title' => $c->title,
            'client' => $c->client_name,
            'industry' => $c->industry,
            'summary' => $c->summary,
            'year' => $c->year,
            'service' => $c->service?->title,
            'headline' => $results[0] ?? null,
            'url' => Localized::route('cases.show', ['slug' => $c->slugFor()]),
            'image' => $c->image('cover'),
        ];
    }

    public static function caseStudy(CaseStudy $c): array
    {
        return [
            ...self::caseCard($c),
            'duration' => $c->duration,
            'challenge' => $c->challenge,
            'solution' => $c->solution,
            'body' => $c->body,
            'results' => $c->resultsFor(),
            'gallery' => $c->images('gallery'),
            'serviceUrl' => $c->service ? Localized::route('services.show', ['slug' => $c->service->slugFor()]) : null,
            'testimonial' => $c->testimonial ? self::testimonial($c->testimonial) : null,
        ];
    }

    public static function team(TeamMember $m): array
    {
        return [
            'id' => $m->id,
            'name' => $m->name,
            'position' => $m->position,
            'bio' => $m->bio,
            'credentials' => $m->credentials,
            'linkedin' => $m->linkedin_url,
            'initials' => $m->initials(),
            'isLeadership' => $m->is_leadership,
            'photo' => $m->image('photo'),
        ];
    }

    public static function testimonial(Testimonial $t): array
    {
        return [
            'id' => $t->id,
            'quote' => $t->quote,
            'name' => $t->author_name,
            'role' => $t->author_role,
            'company' => $t->company,
            'rating' => $t->rating,
            'photo' => $t->image('photo'),
        ];
    }

    public static function client(Client $c): array
    {
        return [
            'id' => $c->id,
            'name' => $c->name,
            'type' => $c->type->value,
            'description' => $c->description,
            'industry' => $c->industry,
            'year' => $c->year,
            'url' => $c->url,
            'logo' => $c->image('logo'),
        ];
    }

    public static function faq(Faq $f): array
    {
        return ['id' => $f->id, 'question' => $f->question, 'answer' => $f->answer];
    }

    public static function category(PostCategory $c): array
    {
        return [
            'id' => $c->id,
            'name' => $c->name,
            'slug' => $c->slugFor(),
            'url' => Localized::route('insights.index', [Localized::categoryParam() => $c->slugFor()]),
        ];
    }

    public static function postCard(Post $p): array
    {
        return [
            'id' => $p->id,
            'title' => $p->title,
            'excerpt' => $p->excerpt,
            'url' => Localized::route('insights.show', ['slug' => $p->slugFor()]),
            'category' => $p->category ? self::category($p->category) : null,
            'readingTime' => $p->reading_time,
            'date' => $p->published_at?->toIso8601String(),
            'dateLabel' => $p->published_at?->translatedFormat(config('site.date_formats')[app()->getLocale()]),
            'author' => $p->author?->name,
            'image' => $p->image('cover'),
            'featured' => $p->is_featured,
        ];
    }

    public static function post(Post $p): array
    {
        [$html, $toc] = self::withToc((string) $p->body);

        return [
            ...self::postCard($p),
            'body' => $html,
            'toc' => $toc,
            'authorDetail' => $p->author ? self::team($p->author) : null,
        ];
    }

    public static function jobCard(JobOpening $j): array
    {
        return [
            'id' => $j->id,
            'title' => $j->title,
            'department' => $j->department,
            'location' => $j->location,
            'type' => $j->employmentLabel(),
            'mode' => $j->workModeLabel(),
            'summary' => $j->summary,
            'closesAt' => $j->closes_at?->translatedFormat(config('site.date_formats')[app()->getLocale()]),
            'url' => Localized::route('careers.show', ['slug' => $j->slugFor()]),
        ];
    }

    public static function job(JobOpening $j): array
    {
        return [
            ...self::jobCard($j),
            'body' => $j->body,
            'salary' => $j->salary_range,
            'isOpen' => $j->isOpen(),
            'applyUrl' => Localized::route('careers.apply', ['slug' => $j->slugFor()]),
        ];
    }

    /**
     * Menambahkan id pada <h2>/<h3> dan mengembalikan daftar isi.
     *
     * @return array{0: string, 1: array<int, array{id: string, text: string, level: int}>}
     */
    public static function withToc(string $html): array
    {
        $toc = [];
        $used = [];

        $html = preg_replace_callback('/<h([23])([^>]*)>(.*?)<\/h\1>/is', function ($m) use (&$toc, &$used) {
            $text = trim(html_entity_decode(strip_tags($m[3])));
            $id = Str::slug($text) ?: Edition::pick('bagian', 'section');
            $base = $id;
            $i = 2;

            while (in_array($id, $used, true)) {
                $id = $base.'-'.$i++;
            }

            $used[] = $id;
            $toc[] = ['id' => $id, 'text' => $text, 'level' => (int) $m[1]];
            $attrs = preg_replace('/\sid="[^"]*"/i', '', $m[2]);

            return "<h{$m[1]} id=\"{$id}\"{$attrs}>{$m[3]}</h{$m[1]}>";
        }, $html) ?? $html;

        return [$html, $toc];
    }
}
