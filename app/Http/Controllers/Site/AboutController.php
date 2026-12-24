<?php

namespace App\Http\Controllers\Site;

use App\Enums\ClientType;
use App\Models\Client;
use App\Models\TeamMember;
use App\Support\ContentCache;
use App\Support\Present;
use Inertia\Response;

class AboutController extends SiteController
{
    public function __invoke(): Response
    {
        $page = $this->page('about');

        $data = ContentCache::remember('about.data', fn () => [
            'team' => TeamMember::query()->visible()->orderByDesc('is_leadership')->orderBy('sort')->with('media')->get()->map(fn ($m) => Present::team($m))->all(),
            'recognition' => Client::query()->visible()->whereIn('type', [ClientType::Certification->value, ClientType::Award->value, ClientType::Partner->value])->orderBy('type')->orderBy('sort')->with('media')->get()->map(fn ($c) => Present::client($c))->all(),
        ]);

        return $this->render('about', [...$this->pageProps($page), ...$data], $this->pageSeo($page, 'about', [$this->crumb($page?->title ?? __('site.nav.about'), 'about')]));
    }
}
