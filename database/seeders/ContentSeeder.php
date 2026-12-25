<?php

namespace Database\Seeders;

use App\Enums\ClientType;
use App\Enums\PublishStatus;
use App\Models\CaseStudy;
use App\Models\Client;
use App\Models\Faq;
use App\Models\JobOpening;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Support\ContentCache;
use App\Support\Edition;
use App\Support\Settings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Spatie\MediaLibrary\HasMedia;

/**
 * Konten contoh berkualitas tinggi (fiktif). GANTI: seluruh isi di database/seeders/content/*.php
 * dan gambar di database/seeders/assets/ sebelum situs dipublikasikan.
 *
 * Edisi internasional (SITE_EDITION=intl) membaca database/seeders/content/intl/<berkas>.php bila ada.
 */
class ContentSeeder extends Seeder
{
    protected function content(string $file): array
    {
        $intl = database_path("seeders/content/intl/{$file}.php");

        if (Edition::isIntl() && is_file($intl)) {
            return require $intl;
        }

        return require database_path("seeders/content/{$file}.php");
    }

    public function run(): void
    {
        $this->settings();
        $this->pages();
        $services = $this->services();
        $team = $this->team();
        $this->testimonials();
        $this->clients();
        $this->cases($services);
        $this->posts($team);
        $this->jobs();

        ContentCache::flush();
    }

    protected function settings(): void
    {
        $s = $this->content('settings');

        Settings::set([
            ...$s,
            'ga4_id' => null,          // GANTI: G-XXXXXXXXXX
            'meta_pixel_id' => null,   // GANTI: ID Pixel
            'google_site_verification' => null,
            'seo_title_suffix' => $s['brand_name'] ?? 'Rangka',
            'default_og_image' => null,
            'appearance' => Settings::defaults()['appearance'],
            'cookie_banner' => true,
        ]);
    }

    protected function pages(): void
    {
        foreach ($this->content('pages') as $key => $p) {
            $body = null;
            $content = $p['content'] ?? [];

            // Halaman legal: isi utama disimpan di rich text `body`.
            if ($key === 'privacy') {
                $body = ['id' => $content['id']['body'] ?? '', 'en' => $content['en']['body'] ?? ''];
                $content = [];
            }

            $page = Page::query()->updateOrCreate(['key' => $key], [
                'title' => $p['title'],
                'subtitle' => $p['subtitle'] ?? null,
                'body' => $body,
                'content' => $content,
                'seo' => $p['seo'] ?? null,
            ]);

            $this->attach($page, 'cover', "page-{$key}.jpg", $p['title']);
        }
    }

    /** @return array<string, Service> */
    protected function services(): array
    {
        $map = [];

        foreach ($this->content('services') as $i => $s) {
            $service = Service::query()->updateOrCreate(['key' => $s['key']], [
                'title' => $s['title'],
                'slug' => $s['slug'],
                'icon' => $s['icon'] ?? null,
                'excerpt' => $s['excerpt'],
                'problem' => $s['problem'],
                'approach' => $s['approach'],
                'outcome' => $s['outcome'],
                'industries' => $s['industries'],
                'deliverables' => $s['deliverables'] ?? null,
                'process' => $s['process'],
                'highlights' => $s['highlights'],
                'is_featured' => (bool) ($s['featured'] ?? false),
                'status' => PublishStatus::Published,
                'published_at' => now()->subMonths(6),
                'sort' => $i + 1,
                'seo' => $s['seo'] ?? null,
            ]);

            $service->faqs()->delete();

            foreach ($s['faqs'] ?? [] as $j => $faq) {
                $service->faqs()->create(['question' => $faq['question'], 'answer' => $faq['answer'], 'sort' => $j + 1, 'is_visible' => true]);
            }

            $this->attach($service, 'cover', "service-{$s['key']}.jpg", $s['title']);
            $map[$s['key']] = $service;
        }

        foreach ($this->content('faqs') as $j => $faq) {
            Faq::query()->updateOrCreate(
                ['service_id' => null, 'sort' => $j + 1],
                ['question' => $faq['question'], 'answer' => $faq['answer'], 'is_visible' => true],
            );
        }

        return $map;
    }

    /** @return array<string, TeamMember> */
    protected function team(): array
    {
        $map = [];

        foreach ($this->content('team') as $i => $m) {
            $member = TeamMember::query()->updateOrCreate(['name' => $m['name']], [
                'position' => $m['position'],
                'bio' => $m['bio'],
                'credentials' => $m['credentials'] ?? null,
                'email' => $m['email'] ?? null,
                'linkedin_url' => $m['linkedin_url'] ?? null,
                'is_leadership' => (bool) ($m['is_leadership'] ?? false),
                'is_visible' => true,
                'sort' => $i + 1,
            ]);

            $this->attach($member, 'photo', 'team-'.($i + 1).'.jpg', ['id' => 'Potret '.$m['name'], 'en' => 'Portrait of '.$m['name']]);
            $map[$m['name']] = $member;
        }

        return $map;
    }

    protected function testimonials(): void
    {
        foreach ($this->content('testimonials') as $i => $t) {
            Testimonial::query()->updateOrCreate(['author_name' => $t['author_name'], 'company' => $t['company'] ?? null, 'is_visible' => true], [
                'quote' => $t['quote'],
                'author_role' => $t['author_role'],
                'rating' => $t['rating'] ?? 5,
                'is_featured' => (bool) ($t['featured'] ?? false),
                'sort' => $i + 1,
            ]);
        }
    }

    protected function clients(): void
    {
        $groups = [
            'clients' => ClientType::Client,
            'partners' => ClientType::Partner,
            'certifications' => ClientType::Certification,
            'awards' => ClientType::Award,
        ];

        foreach ($this->content('clients') as $group => $items) {
            foreach ($items as $i => $c) {
                Client::query()->updateOrCreate(['name' => $c['name'], 'type' => $groups[$group]->value], [
                    'description' => $c['description'] ?? null,
                    'industry' => $c['industry'] ?? null,
                    'url' => $c['url'] ?? null,
                    'year' => $c['year'] ?? null,
                    'is_visible' => true,
                    'sort' => $i + 1,
                ]);
            }
        }
    }

    /** @param  array<string, Service>  $services */
    protected function cases(array $services): void
    {
        foreach ($this->content('case_studies') as $i => $c) {
            $testimonial = null;

            if (! empty($c['testimonial'])) {
                // Testimoni khusus studi kasus (tidak tampil di daftar umum).
                $testimonial = Testimonial::query()->updateOrCreate(
                    ['author_name' => $c['testimonial']['author_name'], 'company' => $c['client_name'], 'is_visible' => false],
                    ['quote' => $c['testimonial']['quote'], 'author_role' => $c['testimonial']['author_role'], 'rating' => 5, 'sort' => 100 + $i],
                );
            }

            $case = CaseStudy::query()->updateOrCreate(['client_name' => $c['client_name']], [
                'service_id' => $services[$c['service']]->id ?? null,
                'testimonial_id' => $testimonial?->id,
                'title' => $c['title'],
                'slug' => $c['slug'],
                'industry' => $c['industry'],
                'year' => $c['year'] ?? null,
                'duration' => $c['duration'] ?? null,
                'summary' => $c['summary'],
                'challenge' => $c['challenge'],
                'solution' => $c['solution'],
                'body' => $c['body'],
                'results' => $c['results'],
                'is_featured' => (bool) ($c['featured'] ?? false),
                'status' => PublishStatus::Published,
                'published_at' => now()->subMonths(5 - min($i, 4))->subDays($i * 3),
                'sort' => $i + 1,
                'seo' => $c['seo'] ?? null,
            ]);

            $this->attach($case, 'cover', 'case-'.($i + 1).'.jpg', $c['title']);

            if ($case->getMedia('gallery')->isEmpty()) {
                foreach ([1, 2] as $g) {
                    $this->attach($case, 'gallery', 'case-'.($i + 1)."-g{$g}.jpg", $c['title'], false);
                }
            }
        }
    }

    /** @param  array<string, TeamMember>  $team */
    protected function posts(array $team): void
    {
        $data = $this->content('posts');
        $categories = [];

        foreach ($data['categories'] as $i => $c) {
            $categories[$c['key']] = PostCategory::query()->updateOrCreate(
                ['slug->id' => $c['slug']['id']],
                ['name' => $c['name'], 'slug' => $c['slug'], 'description' => $c['description'] ?? null, 'sort' => $i + 1],
            );
        }

        foreach ($data['posts'] as $i => $p) {
            $post = Post::query()->where('slug->id', $p['slug']['id'])->first() ?? new Post;
            $post->fill([
                'post_category_id' => $categories[$p['category']]->id ?? null,
                'author_id' => $team[$p['author']]->id ?? null,
                'title' => $p['title'],
                'slug' => $p['slug'],
                'excerpt' => $p['excerpt'],
                'body' => $p['body'],
                'is_featured' => (bool) ($p['featured'] ?? false),
                'status' => PublishStatus::Published,
                'published_at' => now()->subDays($p['published_days_ago'] ?? ($i * 10)),
                'seo' => $p['seo'] ?? null,
            ])->save();

            $this->attach($post, 'cover', 'post-'.($i + 1).'.jpg', $p['title']);
        }
    }

    protected function jobs(): void
    {
        foreach ($this->content('jobs') as $i => $j) {
            $job = JobOpening::query()->where('slug->id', $j['slug']['id'])->first() ?? new JobOpening;
            $job->fill([
                'title' => $j['title'],
                'slug' => $j['slug'],
                'department' => $j['department'],
                'location' => $j['location'] ?? Settings::get('branches.0.city', 'Jakarta'),
                'employment_type' => $j['employment_type'] ?? 'full_time',
                'work_mode' => $j['work_mode'] ?? 'hybrid',
                'salary_range' => $j['salary_range'] ?? null,
                'summary' => $j['summary'],
                'body' => $j['body'],
                'closes_at' => now()->addDays($j['closes_in_days'] ?? 45)->toDateString(),
                'status' => PublishStatus::Published,
                'published_at' => now()->subDays(7 + $i * 5),
                'sort' => $i + 1,
                'seo' => $j['seo'] ?? null,
            ])->save();
        }
    }

    /**
     * Melampirkan gambar contoh (jika tersedia di database/seeders/assets) dengan alt text bilingual.
     */
    protected function attach(Model&HasMedia $model, string $collection, string $file, array|string $alt, bool $single = true): void
    {
        $path = database_path("seeders/assets/{$file}");
        $english = database_path("seeders/assets/en/{$file}");

        // Edisi internasional memakai versi berbahasa Inggris bila tersedia (gambar yang memuat teks).
        if (Edition::isIntl() && is_file($english)) {
            $path = $english;
        }

        // Lewati saat pengujian otomatis (konversi gambar memperlambat test).
        if (app()->runningUnitTests() || ! is_file($path) || ($single && $model->getFirstMedia($collection))) {
            return;
        }

        $alt = is_array($alt) ? $alt : ['id' => $alt, 'en' => $alt];

        $model->addMedia($path)
            ->preservingOriginal()
            ->withCustomProperties(['alt' => $alt])
            ->toMediaCollection($collection);
    }
}
