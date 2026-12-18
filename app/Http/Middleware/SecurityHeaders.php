<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $sendCsp = $this->shouldSendCsp($request);

        if ($sendCsp) {
            Vite::useCspNonce();
        }

        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if ($sendCsp) {
            $header = config('security.csp.report_only')
                ? 'Content-Security-Policy-Report-Only'
                : 'Content-Security-Policy';

            $response->headers->set($header, $this->csp($request));
        }

        return $response;
    }

    /**
     * El panel y Livewire quedan fuera de la CSP pública: sus scripts se
     * revisan aparte antes de desplegar. El resto del sitio sí la recibe.
     */
    private function shouldSendCsp(Request $request): bool
    {
        if (! config('security.csp.enabled')) {
            return false;
        }

        return ! $request->is('admin', 'admin/*', 'livewire', 'livewire/*');
    }

    private function csp(Request $request): string
    {
        $directives = [
            'default-src' => ["'self'"],
            'base-uri' => ["'self'"],
            'object-src' => ["'none'"],
            'frame-ancestors' => ["'self'"],
            'form-action' => ["'self'"],
            'script-src' => ["'self'", "'nonce-".Vite::cspNonce()."'", "'unsafe-eval'"],
            'style-src' => ["'self'", "'unsafe-inline'"],
            'img-src' => ["'self'", 'data:', 'blob:'],
            'font-src' => ["'self'", 'data:'],
            'connect-src' => ["'self'"],
            'media-src' => ["'self'"],
            'manifest-src' => ["'self'"],
            'frame-src' => ["'none'"],
        ];

        if ($this->analyticsEnabled()) {
            $directives['script-src'][] = 'https://www.googletagmanager.com';
            $directives['img-src'][] = 'https://www.google-analytics.com';
            $directives['connect-src'][] = 'https://www.google-analytics.com';
            $directives['connect-src'][] = 'https://*.google-analytics.com';
        }

        if ($this->adsenseEnabled()) {
            $directives['script-src'][] = 'https://pagead2.googlesyndication.com';
            $directives['script-src'][] = 'https://*.googlesyndication.com';
            $directives['script-src'][] = 'https://*.google.com';
            $directives['img-src'][] = 'https://*.google.com';
            $directives['img-src'][] = 'https://*.googlesyndication.com';
            $directives['img-src'][] = 'https://*.doubleclick.net';
            $directives['connect-src'][] = 'https://*.google.com';
            $directives['connect-src'][] = 'https://*.googlesyndication.com';
            $directives['connect-src'][] = 'https://*.doubleclick.net';
            $directives['frame-src'] = [
                'https://googleads.g.doubleclick.net',
                'https://*.google.com',
                'https://*.googlesyndication.com',
            ];
        }

        if ($request->isSecure()) {
            $directives['upgrade-insecure-requests'] = [];
        }

        $reportUri = (string) config('security.csp.report_uri');

        if ($reportUri !== '') {
            $directives['report-uri'] = [$reportUri];
        }

        return collect($directives)
            ->map(fn (array $sources, string $name): string => trim($name.' '.implode(' ', $sources)))
            ->implode('; ');
    }

    private function analyticsEnabled(): bool
    {
        return config('analytics.enabled')
            && preg_match('/^G-[A-Z0-9]{6,}$/', (string) config('analytics.ga4_id')) === 1;
    }

    private function adsenseEnabled(): bool
    {
        return config('adsense.enabled')
            && preg_match('/^ca-pub-\d{10,20}$/', (string) config('adsense.client')) === 1;
    }
}
