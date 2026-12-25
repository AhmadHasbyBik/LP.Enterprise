<?php

namespace App\Http\Controllers\Site;

use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use App\Http\Requests\ContactRequest;
use App\Models\Faq;
use App\Models\Lead;
use App\Models\Service;
use App\Notifications\NewLead;
use App\Support\Localized;
use App\Support\Notify;
use App\Support\Present;
use App\Support\Schema;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Inertia\Response;

class ContactController extends SiteController
{
    public function show(Request $request): Response
    {
        $page = $this->page('contact');
        $locale = app()->getLocale();

        $seo = $this->pageSeo($page, 'contact', [$this->crumb($page?->title ?? __('site.nav.contact'), 'contact')])
            ->schema(...Schema::localBusinesses());

        return $this->render('contact/index', [
            ...$this->pageProps($page),
            'services' => Service::query()->published()->orderBy('sort')->get()->map(fn ($s) => ['id' => $s->id, 'title' => $s->title])->all(),
            'needs' => collect(Lead::options('needs', $locale))->map(fn ($l, $k) => ['value' => $k, 'label' => $l])->values()->all(),
            'sizes' => collect(Lead::options('company_sizes', $locale))->map(fn ($l, $k) => ['value' => $k, 'label' => $l])->values()->all(),
            'budgets' => collect(__('site.contact.budgets'))->map(fn ($l, $k) => ['value' => $k, 'label' => $l])->values()->all(),
            'timelines' => collect(__('site.contact.timelines'))->map(fn ($l, $k) => ['value' => $k, 'label' => $l])->values()->all(),
            'faqs' => Faq::query()->visible()->whereNull('service_id')->orderBy('sort')->limit(4)->get()->map(fn ($f) => Present::faq($f))->all(),
            'preselect' => [
                'service' => $request->integer('layanan') ?: $request->integer('service') ?: null,
            ],
            'formStartedAt' => now()->timestamp,
        ], $seo);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $lead = Lead::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'company' => $data['company'] ?? null,
            'position' => $data['position'] ?? null,
            'company_size' => $data['company_size'] ?? null,
            'service_id' => $data['service_id'] ?? null,
            'needs' => $data['needs'] ?? [],
            'budget' => $data['budget'] ?? null,
            'timeline' => $data['timeline'] ?? null,
            'message' => $data['message'] ?? null,
            'status' => LeadStatus::New,
            'source' => LeadSource::Website,
            'utm' => array_filter($data['utm'] ?? []) ?: null,
            'landing_page' => isset($data['landing_page']) ? substr($data['landing_page'], 0, 250) : null,
            'referrer' => isset($data['referrer']) ? substr($data['referrer'], 0, 250) : null,
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 250),
            'sort' => (int) Lead::query()->where('status', LeadStatus::New->value)->min('sort') - 1,
        ]);

        Notify::admins(new NewLead($lead), 'ViewAny:Lead');

        if ($to = Settings::get('lead_email') ?: config('site.lead_notification_email')) {
            Notification::route('mail', $to)->notify(new NewLead($lead));
        }

        return redirect()->to(Localized::route('contact.thanks'))->with('lead_submitted', true);
    }

    public function thanks(Request $request): Response|RedirectResponse
    {
        $page = $this->page('contact');

        $seo = $this->pageSeo($page, 'contact.thanks')->title(__('site.contact.thanks_title'))->noindex();

        return $this->render('contact/thanks', $this->pageProps($page), $seo);
    }
}
