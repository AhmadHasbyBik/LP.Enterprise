<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Edition;
use App\Support\SitemapGenerator;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /'.Edition::slug('pratinjau'), 'Disallow: /livewire', 'Disallow: /*?q=', 'Allow: /', '', 'Sitemap: '.url('sitemap.xml')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /** Fallback jika public/sitemap.xml belum dibuat (normalnya file statis dilayani langsung oleh server). */
    public function sitemap(): Response
    {
        $path = public_path('sitemap.xml');

        if (! File::exists($path)) {
            SitemapGenerator::generate();
        }

        return response(File::get($path), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
