<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\JobOpening;
use App\Models\Post;
use App\Models\Service;
use App\Support\Edition;
use Carbon\Carbon;
use Inertia\Response;

/**
 * Pratinjau konten (termasuk draf) lewat URL bertanda tangan dari panel admin.
 */
class PreviewController extends Controller
{
    public function __invoke(string $type, int $id, ?string $locale = null): Response
    {
        $locale ??= config('site.default_locale');
        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return match ($type) {
            Edition::slug('layanan') => app(ServiceController::class)->present(Service::with(['media', 'faqs'])->findOrFail($id), true),
            Edition::slug('studi-kasus') => app(CaseStudyController::class)->present(CaseStudy::with(['media', 'service', 'testimonial'])->findOrFail($id), true),
            Edition::slug('artikel') => app(InsightController::class)->present(Post::with(['media', 'category', 'author'])->findOrFail($id), true),
            Edition::slug('lowongan') => app(CareerController::class)->present(JobOpening::findOrFail($id), true),
            default => abort(404),
        };
    }
}
