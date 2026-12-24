<?php

namespace App\Http\Controllers\Site;

use App\Models\CaseStudy;
use App\Models\Service;
use App\Support\ContentCache;
use App\Support\Localized;
use App\Support\Present;
use App\Support\Schema;
use App\Support\Seo;
use Inertia\Response;

class ServiceController extends SiteController
{
    public function index(): Response
    {
        $page = $this->page('services');

        $services = ContentCache::remember('services.index', fn () => Service::query()->published()->orderBy('sort')->with('media')->get()->map(fn ($s) => [
            ...Present::serviceCard($s),
            'deliverables' => array_values((array) $s->deliverables),
        ])->all());

        return $this->render('services/index', [...$this->pageProps($page), 'services' => $services],
            $this->pageSeo($page, 'services.index', [$this->crumb($page?->title ?? __('site.nav.services'), 'services.index')]));
    }

    public function show(string $slug): Response
    {
        $service = Service::query()->published()->whereSlug($slug)->with(['media', 'faqs'])->firstOrFail();

        return $this->present($service);
    }

    public function present(Service $service, bool $preview = false): Response
    {
        $url = Localized::route('services.show', ['slug' => $service->slugFor()]);
        $data = Present::service($service);

        $related = CaseStudy::query()->published()->where('service_id', $service->id)->with(['media', 'service'])->limit(3)->get()->map(fn ($c) => Present::caseCard($c))->all();
        $others = Service::query()->published()->whereKeyNot($service->id)->orderBy('sort')->limit(3)->get()->map(fn ($s) => Present::serviceCard($s))->all();

        $seo = Seo::make()
            ->title($service->seoTitle() ?: $service->title)
            ->description($service->seoDescription() ?: $service->excerpt)
            ->image($service->ogImageUrl())
            ->alternates(Localized::alternates('services.show', fn ($l) => ($s = $service->getTranslation('slug', $l, false)) ? ['slug' => $s] : null))
            ->breadcrumbs([
                $this->homeCrumb(),
                $this->crumb(__('site.nav.services'), 'services.index'),
                ['name' => $service->title, 'url' => $url],
            ])
            ->schema(Schema::service($service, $url), Schema::faq($data['faqs']) ?? [])
            ->noindex($preview || $service->seoNoindex());

        return $this->render('services/show', ['service' => $data, 'cases' => $related, 'others' => $others, 'preview' => $preview], $seo);
    }
}
