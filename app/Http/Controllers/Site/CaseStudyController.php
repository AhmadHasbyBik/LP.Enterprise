<?php

namespace App\Http\Controllers\Site;

use App\Models\CaseStudy;
use App\Support\ContentCache;
use App\Support\Localized;
use App\Support\Present;
use App\Support\Schema;
use App\Support\Seo;
use Inertia\Response;

class CaseStudyController extends SiteController
{
    public function index(): Response
    {
        $page = $this->page('cases');

        $cases = ContentCache::remember('cases.index', fn () => CaseStudy::query()->published()->orderByDesc('is_featured')->orderBy('sort')->with(['media', 'service'])->get()->map(fn ($c) => Present::caseCard($c))->all());

        return $this->render('cases/index', [...$this->pageProps($page), 'cases' => $cases],
            $this->pageSeo($page, 'cases.index', [$this->crumb($page?->title ?? __('site.nav.cases'), 'cases.index')]));
    }

    public function show(string $slug): Response
    {
        $case = CaseStudy::query()->published()->whereSlug($slug)->with(['media', 'service', 'testimonial'])->firstOrFail();

        return $this->present($case);
    }

    public function present(CaseStudy $case, bool $preview = false): Response
    {
        $url = Localized::route('cases.show', ['slug' => $case->slugFor()]);
        $image = $case->ogImageUrl();

        $next = CaseStudy::query()->published()->whereKeyNot($case->id)
            ->where('sort', '>=', $case->sort)->orderBy('sort')->with(['media', 'service'])->first()
            ?? CaseStudy::query()->published()->whereKeyNot($case->id)->orderBy('sort')->with(['media', 'service'])->first();

        $seo = Seo::make()
            ->title($case->seoTitle() ?: $case->title)
            ->description($case->seoDescription() ?: $case->summary)
            ->image($image)
            ->type('article')
            ->alternates(Localized::alternates('cases.show', fn ($l) => ($s = $case->getTranslation('slug', $l, false)) ? ['slug' => $s] : null))
            ->breadcrumbs([
                $this->homeCrumb(),
                $this->crumb(__('site.nav.cases'), 'cases.index'),
                ['name' => $case->title, 'url' => $url],
            ])
            ->schema(Schema::caseStudy($case, $url, $image))
            ->noindex($preview || $case->seoNoindex());

        return $this->render('cases/show', [
            'caseStudy' => Present::caseStudy($case),
            'next' => $next ? Present::caseCard($next) : null,
            'preview' => $preview,
        ], $seo);
    }
}
