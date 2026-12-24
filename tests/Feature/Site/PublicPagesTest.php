<?php

namespace Tests\Feature\Site;

use App\Models\CaseStudy;
use App\Models\JobOpening;
use App\Models\Post;
use App\Models\Service;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;

class PublicPagesTest extends SiteTestCase
{
    public static function listPages(): array
    {
        return [
            'beranda' => ['home', 'home'],
            'tentang' => ['about', 'about'],
            'layanan' => ['services.index', 'services/index'],
            'studi kasus' => ['cases.index', 'cases/index'],
            'wawasan' => ['insights.index', 'insights/index'],
            'karier' => ['careers.index', 'careers/index'],
            'kontak' => ['contact', 'contact/index'],
            'privasi' => ['privacy', 'legal'],
        ];
    }

    #[DataProvider('listPages')]
    public function test_static_pages_render_in_both_languages(string $route, string $component): void
    {
        foreach (['id', 'en'] as $locale) {
            $response = $this->get($this->url($route, [], $locale));

            $response->assertOk()
                ->assertHeader('Content-Language', $locale)
                ->assertSee('<html lang="'.$locale.'"', false)
                ->assertSee('hreflang="x-default"', false)
                ->assertSee('rel="canonical"', false)
                ->assertSee('application/ld+json', false)
                ->assertInertia(fn (Assert $page) => $page
                    ->component($component)
                    ->where('locale', $locale)
                    ->has('seo.title')
                    ->has('seo.urls.id')
                    ->has('seo.urls.en'));
        }
    }

    public function test_detail_pages_render_with_localized_slugs(): void
    {
        $items = [
            ['services.show', Service::query()->published()->first(), 'services/show'],
            ['cases.show', CaseStudy::query()->published()->first(), 'cases/show'],
            ['insights.show', Post::query()->published()->first(), 'insights/show'],
            ['careers.show', JobOpening::query()->published()->first(), 'careers/show'],
        ];

        foreach ($items as [$route, $model, $component]) {
            $this->assertNotNull($model, "Data contoh untuk {$route} tidak ada.");

            foreach (['id', 'en'] as $locale) {
                $this->get($this->url($route, ['slug' => $model->slugFor($locale)], $locale))
                    ->assertOk()
                    ->assertInertia(fn (Assert $page) => $page->component($component)->where('locale', $locale));
            }
        }
    }

    public function test_language_switcher_alternates_point_to_translated_slug(): void
    {
        $service = Service::query()->published()->firstOrFail();
        $idSlug = $service->slugFor('id');
        $enSlug = $service->slugFor('en');
        $this->assertNotSame($idSlug, $enSlug);

        $this->get($this->url('services.show', ['slug' => $idSlug]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('seo.urls.en', $this->url('services.show', ['slug' => $enSlug], 'en'))
                ->where('seo.urls.id', $this->url('services.show', ['slug' => $idSlug], 'id')))
            ->assertSee('hreflang="en" href="'.$this->url('services.show', ['slug' => $enSlug], 'en').'"', false);
    }

    public function test_english_routes_are_prefixed_and_indonesian_is_default(): void
    {
        $this->assertSame(url('/'), $this->url('home'));
        $this->assertSame(url('/en'), $this->url('home', [], 'en'));
        $this->assertSame(url('/layanan'), $this->url('services.index'));
        $this->assertSame(url('/en/services'), $this->url('services.index', [], 'en'));
    }

    public function test_draft_and_unknown_content_return_branded_404(): void
    {
        $service = Service::query()->firstOrFail();
        $service->update(['status' => 'draft']);

        $this->get($this->url('services.show', ['slug' => $service->slugFor('id')]))
            ->assertNotFound()
            ->assertInertia(fn (Assert $page) => $page->component('error')->where('status', 404));

        $this->get('/halaman-yang-tidak-ada')->assertNotFound()->assertInertia(fn (Assert $page) => $page->component('error'));
        $this->get('/en/missing-page')->assertNotFound()->assertInertia(fn (Assert $page) => $page->component('error')->where('locale', 'en'));
    }

    public function test_insights_can_be_searched_and_filtered(): void
    {
        $post = Post::query()->published()->firstOrFail();
        $word = str($post->getTranslation('title', 'id'))->explode(' ')->sortByDesc(fn ($w) => mb_strlen($w))->first();

        $this->get($this->url('insights.index').'?q='.urlencode($word))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('insights/index')->where('posts.data.0.id', $post->id));
    }

    public function test_seo_endpoints(): void
    {
        $this->get('/robots.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $this->get('/sitemap.xml')->assertOk()->assertSee('<urlset', false)->assertSee('hreflang', false);
        $this->get($this->url('insights.rss'))->assertOk()->assertSee('<rss', false);
        $this->get($this->url('insights.rss', [], 'en'))->assertOk()->assertSee('<language>en-US</language>', false);
    }

    public function test_security_headers_are_present(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy')
            ->assertHeader('X-Frame-Options');
    }
}
