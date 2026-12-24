<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Header keamanan untuk seluruh situs. Situs publik memakai CSP ketat berbasis nonce;
 * panel admin (Livewire/Alpine) memakai CSP yang lebih longgar.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = Str::random(32);
        Vite::useCspNonce($nonce);
        app()->instance('csp-nonce', $nonce);

        /** @var Response $response */
        $response = $next($request);

        $headers = $response->headers;
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        $headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        if ($request->isSecure()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if (! $headers->has('Content-Security-Policy') && ! app()->isLocal()) {
            $headers->set('Content-Security-Policy', $this->policy($request, $nonce));
        }

        return $response;
    }

    protected function policy(Request $request, string $nonce): string
    {
        $isAdmin = $request->is('admin', 'admin/*', 'livewire*', 'filament/*');

        $script = $isAdmin
            ? "'self' 'unsafe-inline' 'unsafe-eval'"
            : "'self' 'nonce-{$nonce}' 'strict-dynamic' https://www.googletagmanager.com https://connect.facebook.net";

        $directives = [
            'default-src' => "'self'",
            'script-src' => $script,
            'style-src' => "'self' 'unsafe-inline'",
            'img-src' => "'self' data: blob: https:",
            'font-src' => "'self' data:",
            'connect-src' => "'self' https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com https://www.facebook.com https://connect.facebook.net",
            'frame-src' => "'self' https://www.google.com https://maps.google.com https://www.youtube-nocookie.com",
            'media-src' => "'self' blob:",
            'object-src' => "'none'",
            'base-uri' => "'self'",
            'form-action' => "'self' https://wa.me https://api.whatsapp.com",
            'frame-ancestors' => "'self'",
            'upgrade-insecure-requests' => '',
        ];

        return collect($directives)->map(fn ($v, $k) => trim("{$k} {$v}"))->implode('; ');
    }
}
