<?php

namespace App\Http\Controllers\Site;

use Inertia\Response;

class PageController extends SiteController
{
    public function privacy(): Response
    {
        $page = $this->page('privacy');

        return $this->render('legal', $this->pageProps($page),
            $this->pageSeo($page, 'privacy', [$this->crumb($page?->title ?? __('site.nav.privacy'), 'privacy')]));
    }
}
