<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
        if (! window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('reveal-ready');
        }
    </script>

    @php
        $rawTitle = trim($__env->yieldContent('title'));
        $pageTitle = $rawTitle !== '' ? $rawTitle.' · '.$site['brand'] : $site['seo']['title'];
        $pageDescription = trim($__env->yieldContent('description')) ?: $site['seo']['description'];
        $robots = trim($__env->yieldContent('robots')) ?: ($site['indexable'] ? 'index, follow' : 'noindex, nofollow');
        $faviconUrl = $site['favicon_url'] ?: asset('favicon.svg');
        $faviconType = $site['favicon_url'] ? ($site['favicon_mime'] ?: 'image/svg+xml') : 'image/svg+xml';
        $canonicalUrl = trim($__env->yieldContent('canonical')) ?: url()->current();
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="robots" content="{{ $robots }}">
    <meta name="author" content="{{ $site['display_name'] }}">
    <meta name="theme-color" content="#ffffff">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="es-co" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $canonicalUrl }}">
    <link rel="icon" href="{{ $faviconUrl }}" type="{{ $faviconType }}">

    @if (config('adsense.enabled') && preg_match('/^ca-pub-\d{10,20}$/', (string) config('adsense.client')) === 1)
        <meta name="google-adsense-account" content="{{ config('adsense.client') }}">
    @endif

    @php
        $consentScripts = [];
        $ga4Id = (string) config('analytics.ga4_id');

        if (config('analytics.enabled') && preg_match('/^G-[A-Z0-9]{6,}$/', $ga4Id) === 1) {
            $consentScripts['analytics'] = $ga4Id;
        }

        if (config('adsense.enabled') && preg_match('/^ca-pub-\d{10,20}$/', (string) config('adsense.client')) === 1) {
            $consentScripts['ads'] = config('adsense.client');
        }
    @endphp

    @if ($consentScripts !== [])
        <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" type="application/json" id="consent-scripts-config">@json($consentScripts)</script>
    @endif

    @stack('structured_data')

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site['brand'] }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:locale" content="es_CO">
    @if ($site['og_image_url'])
        <meta property="og:image" content="{{ $site['og_image_url'] }}">
        <meta property="og:image:alt" content="{{ $site['og_image_alt'] ?: $site['brand'] }}">
    @endif

    <meta name="twitter:card" content="{{ $site['og_image_url'] ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    @if ($site['og_image_url'])
        <meta name="twitter:image" content="{{ $site['og_image_url'] }}">
    @endif

    <style>
        :root {
            --accent-50: {{ $site['accent']['50'] }};
            --accent-100: {{ $site['accent']['100'] }};
            --accent-200: {{ $site['accent']['200'] }};
            --accent-600: {{ $site['accent']['600'] }};
            --accent-700: {{ $site['accent']['700'] }};
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    <noscript>
        <style>[x-cloak]:not([data-js-only]) { display: block !important; }</style>
    </noscript>
</head>
<body class="min-h-screen bg-white text-slate-900 antialiased">
    <a
        href="#contenido"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-slate-900 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white"
    >
        Saltar al contenido
    </a>

    <x-site.header />

    @if ($site['is_placeholder'] && app()->environment('local'))
        <div class="border-b border-amber-200 bg-amber-50 px-5 py-2 text-center text-xs font-medium text-amber-900">
            Entorno de desarrollo · Identidad y contenido pendientes de configurar en el CMS.
        </div>
    @endif

    <main id="contenido">
        @yield('content')
    </main>

    <x-site.footer />
    <x-site.cookie-banner />
</body>
</html>
