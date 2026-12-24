<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use App\Support\Localized;
use App\Support\Seo;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);

        $middleware->web(append: [
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->alias(['locale' => SetLocale::class]);

        // Cookie consent dibaca di sisi klien.
        $middleware->encryptCookies(except: ['rangka_consent']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Halaman error bermerek (404, 403, 419, 429, 500, 503) untuk situs publik.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $status = $response->getStatusCode();
            $isPublic = ! $request->is('admin', 'admin/*', 'livewire*', 'filament/*', 'up', 'storage/*', 'build/*');
            $branded = in_array($status, [403, 404, 429, 503], true)
                || (in_array($status, [500], true) && ! config('app.debug'));

            $wantsJson = $request->expectsJson() && ! $request->header('X-Inertia');

            // Sesi/CSRF kedaluwarsa: kembali ke halaman sebelumnya dengan pesan ramah.
            if ($status === 419 && $isPublic && ! $wantsJson) {
                return back()->with('success', __('site.errors.expired'));
            }

            if (! $isPublic || ! $branded || $wantsJson) {
                return $response;
            }

            $locale = in_array($request->segment(1), config('site.locales'), true) ? $request->segment(1) : config('site.default_locale');
            app()->setLocale($locale);

            try {
                $home = Localized::alternates('home');
                $seo = Seo::make()->title(__("site.errors.{$status}.title"))->alternates($home)->noindex()->toArray();
            } catch (Throwable) {
                $seo = ['title' => (string) $status, 'noindex' => true, 'jsonLd' => [], 'alternates' => [], 'urls' => []];
            }

            return Inertia::render('error', ['status' => $status, 'seo' => $seo])
                ->toResponse($request)
                ->setStatusCode($status);
        });
    })->create();
