<?php

namespace App\Http\Controllers\Site;

use App\Enums\ClientType;
use App\Models\CaseStudy;
use App\Models\Client;
use App\Models\Post;
use App\Models\Service;
use App\Models\Testimonial;
use App\Support\ContentCache;
use App\Support\Present;
use App\Support\Schema;
use App\Support\Settings;
use Inertia\Response;

class HomeController extends SiteController
{
    public function __invoke(): Response
    {
        $page = $this->page('home');

        $data = ContentCache::remember('home.data', fn () => [
            'services' => Service::query()->published()->orderBy('sort')->with('media')->get()->map(fn ($s) => Present::serviceCard($s))->all(),
            'cases' => CaseStudy::query()->published()->orderByDesc('is_featured')->orderBy('sort')->with(['media', 'service'])->limit(6)->get()->map(fn ($c) => Present::caseCard($c))->all(),
            'clients' => Client::query()->visible()->ofType(ClientType::Client)->orderBy('sort')->with('media')->get()->map(fn ($c) => Present::client($c))->all(),
            'testimonials' => Testimonial::query()->visible()->orderByDesc('is_featured')->orderBy('sort')->with('media')->limit(6)->get()->map(fn ($t) => Present::testimonial($t))->all(),
            'posts' => Post::query()->published()->latest('published_at')->with(['media', 'category', 'author'])->limit(3)->get()->map(fn ($p) => Present::postCard($p))->all(),
        ]);

        $seo = $this->pageSeo($page, 'home')
            ->title($page?->seoTitle() ?: Settings::get('brand_name').' — '.Settings::t('tagline'), true)
            ->schema([
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => Settings::get('brand_name'),
                'url' => url('/'),
                'inLanguage' => app()->getLocale(),
                'publisher' => ['@id' => Schema::organizationId()],
            ]);

        return $this->render('home', [...$this->pageProps($page), ...$data], $seo);
    }
}
