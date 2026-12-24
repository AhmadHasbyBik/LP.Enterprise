<?php

namespace App\Http\Controllers\Site;

use App\Enums\ApplicationStatus;
use App\Http\Requests\JobApplicationRequest;
use App\Models\JobApplication;
use App\Models\JobOpening;
use App\Notifications\NewJobApplication;
use App\Support\Localized;
use App\Support\Notify;
use App\Support\Present;
use App\Support\Schema;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;

class CareerController extends SiteController
{
    public function index(): Response
    {
        $page = $this->page('careers');
        $jobs = JobOpening::query()->open()->orderBy('sort')->get()->map(fn ($j) => Present::jobCard($j))->all();

        return $this->render('careers/index', [...$this->pageProps($page), 'jobs' => $jobs],
            $this->pageSeo($page, 'careers.index', [$this->crumb($page?->title ?? __('site.nav.careers'), 'careers.index')]));
    }

    public function show(string $slug): Response
    {
        $job = JobOpening::query()->published()->whereSlug($slug)->firstOrFail();

        return $this->present($job);
    }

    public function present(JobOpening $job, bool $preview = false): Response
    {
        $url = Localized::route('careers.show', ['slug' => $job->slugFor()]);

        $seo = Seo::make()
            ->title($job->seoTitle() ?: $job->title)
            ->description($job->seoDescription() ?: $job->summary)
            ->alternates(Localized::alternates('careers.show', fn ($l) => ($s = $job->getTranslation('slug', $l, false)) ? ['slug' => $s] : null))
            ->breadcrumbs([
                $this->homeCrumb(),
                $this->crumb(__('site.nav.careers'), 'careers.index'),
                ['name' => $job->title, 'url' => $url],
            ])
            ->schema($job->isOpen() ? Schema::jobPosting($job, $url) : [])
            ->noindex($preview || ! $job->isOpen() || $job->seoNoindex());

        return $this->render('careers/show', ['job' => Present::job($job), 'preview' => $preview], $seo);
    }

    public function apply(JobApplicationRequest $request, string $slug): RedirectResponse
    {
        $job = JobOpening::query()->open()->whereSlug($slug)->firstOrFail();

        $application = JobApplication::create([
            ...$request->safe()->only(['name', 'email', 'phone', 'linkedin_url', 'portfolio_url', 'cover_letter']),
            'job_opening_id' => $job->id,
            'status' => ApplicationStatus::New,
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 250),
        ]);

        $application->addMediaFromRequest('cv')
            ->usingFileName('cv-'.$application->id.'-'.now()->format('YmdHis').'.'.$request->file('cv')->extension())
            ->toMediaCollection('cv');

        Notify::admins(new NewJobApplication($application), 'ViewAny:JobApplication');

        return back()->with('applied', true)->with('success', __('site.careers.applied'));
    }
}
