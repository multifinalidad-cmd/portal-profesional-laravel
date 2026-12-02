<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $pageTitle = trim($__env->yieldContent('title')) ?: $site['seo']['title'];
        $pageDescription = trim($__env->yieldContent('description')) ?: $site['seo']['description'];
        $robots = trim($__env->yieldContent('robots')) ?: ($site['is_placeholder'] ? 'noindex, nofollow' : 'index, follow');
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="robots" content="{{ $robots }}">
    <meta name="author" content="{{ $site['name'] }}">
    <meta name="theme-color" content="#ffffff">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site['brand'] }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="es_CO">

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <noscript>
        <style>[x-cloak] { display: block !important; }</style>
    </noscript>
</head>
<body class="min-h-screen bg-white text-slate-900">
    <a
        href="#contenido"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-slate-900 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white"
    >
        Saltar al contenido
    </a>

    <x-site.header />

    @if ($site['is_placeholder'] && app()->environment('local'))
        <div class="border-b border-amber-200 bg-amber-50 px-5 py-2 text-center text-xs font-medium text-amber-900">
            Entorno de desarrollo · Identidad y contenido pendientes de configurar en las etapas E2–E4.
        </div>
    @endif

    <main id="contenido">
        @yield('content')
    </main>

    <x-site.footer />
</body>
</html>
