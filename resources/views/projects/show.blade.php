@extends('layouts.app')

@php
    $metaDescription = $project->seo_description
        ?: \Illuminate\Support\Str::limit(strip_tags($project->summary), 155);
    $technologies = $project->technologyList();
@endphp

@section('title', $project->seo_title ?: $project->title)
@section('description', $metaDescription)

@push('structured_data')
    @php
        $pageUrl = $project->url();

        $creativeWork = array_filter([
            '@type' => 'CreativeWork',
            '@id' => $pageUrl.'#project',
            'name' => $project->title,
            'description' => strip_tags($project->summary),
            'url' => $pageUrl,
            'image' => $project->image?->url(1280),
            'datePublished' => $project->published_at?->toIso8601String(),
            'inLanguage' => 'es-CO',
            'creator' => [
                '@type' => 'Organization',
                'name' => $site['brand'],
                'url' => route('home'),
            ],
            'keywords' => $technologies,
        ], fn ($value): bool => filled($value));

        $structuredData = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebPage',
                    '@id' => $pageUrl.'#page',
                    'url' => $pageUrl,
                    'name' => $project->seo_title ?: $project->title,
                    'description' => $metaDescription,
                    'inLanguage' => 'es-CO',
                    'isPartOf' => [
                        '@type' => 'WebSite',
                        'name' => $site['brand'],
                        'url' => route('home'),
                    ],
                    'mainEntity' => ['@id' => $pageUrl.'#project'],
                ],
                $creativeWork,
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        [
                            '@type' => 'ListItem',
                            'position' => 1,
                            'name' => 'Inicio',
                            'item' => route('home'),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 2,
                            'name' => 'Proyectos',
                            'item' => route('projects.index'),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 3,
                            'name' => $project->title,
                            'item' => $pageUrl,
                        ],
                    ],
                ],
            ],
        ];
    @endphp

    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

@section('content')
    <div class="border-b border-slate-200 bg-white">
        <nav class="mx-auto w-full max-w-7xl px-5 py-4 sm:px-8" aria-label="Ruta de navegación">
            <ol class="flex flex-wrap items-center gap-1.5 text-xs text-slate-500">
                <li><a href="{{ route('home') }}" class="transition hover:text-slate-900">Inicio</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('projects.index') }}" class="transition hover:text-slate-900">Proyectos</a></li>
                <li aria-hidden="true">/</li>
                <li><span class="font-medium text-slate-900" aria-current="page">{{ $project->title }}</span></li>
            </ol>
        </nav>
    </div>

    <article>
        <header class="relative overflow-hidden border-b border-slate-200 bg-white">
            <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                <div class="absolute -right-32 -top-24 h-80 w-80 rounded-full bg-accent-50 blur-3xl"></div>
            </div>

            <div class="mx-auto grid w-full max-w-7xl gap-10 px-5 py-14 sm:px-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)] lg:items-center lg:py-16">
                <div>
                    @if ($project->category)
                        <p class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <span class="h-1.5 w-1.5 rounded-full bg-accent-600" aria-hidden="true"></span>
                            {{ $project->category->name }}
                        </p>
                    @endif

                    <h1 class="mt-5 text-4xl font-semibold leading-[1.08] tracking-tight text-slate-900 sm:text-5xl">
                        {{ $project->title }}
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                        {{ $project->summary }}
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        @if ($project->website_url)
                            <a
                                href="{{ $project->website_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-full bg-accent-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-700"
                            >
                                Visitar el sitio
                                <x-ui.icon name="external-link" :size="16" />
                            </a>
                        @endif
                        <a href="{{ route('quote') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                            Cotizar un proyecto similar
                            <x-ui.icon name="arrow-up-right" :size="16" />
                        </a>
                    </div>
                </div>

                <figure class="overflow-hidden rounded-3xl border border-slate-200 bg-slate-100 shadow-sm">
                    @if ($project->image)
                        <img
                            src="{{ $project->image->url(1280) }}"
                            alt="Captura del sitio {{ $project->title }}"
                            width="{{ $project->image->width }}"
                            height="{{ $project->image->height }}"
                            loading="eager"
                            decoding="async"
                            class="aspect-[16/10] w-full object-cover"
                        >
                    @else
                        <div class="grid aspect-[16/10] w-full place-items-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400">
                            <x-ui.icon name="globe" :size="44" />
                        </div>
                    @endif
                    <figcaption class="border-t border-slate-200 bg-white px-4 py-3 text-xs text-slate-500">
                        Captura de la portada de
                        @if ($project->website_url)
                            <a href="{{ $project->website_url }}" target="_blank" rel="noopener noreferrer" class="font-medium text-slate-700 underline decoration-slate-300 underline-offset-2 hover:text-slate-900">
                                {{ parse_url($project->website_url, PHP_URL_HOST) ?: $project->title }}
                            </a>
                        @else
                            {{ $project->title }}
                        @endif
                        .
                    </figcaption>
                </figure>
            </div>
        </header>

        <div class="mx-auto grid w-full max-w-7xl gap-12 px-5 py-14 sm:px-8 lg:grid-cols-[minmax(0,1fr)_320px] lg:items-start lg:py-16">
            <div class="space-y-10">
                @if ($project->description)
                    <section aria-labelledby="descripcion-title">
                        <h2 id="descripcion-title" class="text-xl font-semibold tracking-tight text-slate-900">
                            Sobre el proyecto
                        </h2>
                        <p class="mt-4 whitespace-pre-line text-base leading-relaxed text-slate-600">
                            {{ $project->description }}
                        </p>
                    </section>
                @endif

                @foreach ([
                    'problem' => 'El reto',
                    'solution' => 'La solución',
                    'scope' => 'Alcance',
                    'results' => 'Resultados',
                ] as $field => $heading)
                    @if (filled($project->{$field}))
                        <section aria-labelledby="{{ $field }}-title">
                            <h2 id="{{ $field }}-title" class="text-xl font-semibold tracking-tight text-slate-900">
                                {{ $heading }}
                            </h2>
                            <p class="mt-4 whitespace-pre-line text-base leading-relaxed text-slate-600">
                                {{ $project->{$field} }}
                            </p>
                        </section>
                    @endif
                @endforeach

                @if ($technologies !== [])
                    <section aria-labelledby="tecnologias-title">
                        <h2 id="tecnologias-title" class="text-xl font-semibold tracking-tight text-slate-900">
                            Tecnologías
                        </h2>
                        <ul class="mt-4 flex flex-wrap gap-2">
                            @foreach ($technologies as $technology)
                                <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700">
                                    {{ $technology }}
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            <aside class="space-y-6" aria-label="Ficha del proyecto">
                <div class="rounded-3xl border border-slate-200 bg-white p-6">
                    <h2 class="text-base font-semibold text-slate-900">Ficha rápida</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        @if ($project->category)
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-slate-500">Categoría</dt>
                                <dd class="text-right font-medium text-slate-900">{{ $project->category->name }}</dd>
                            </div>
                        @endif
                        @if ($project->client_permission && $project->client_name)
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-slate-500">Cliente</dt>
                                <dd class="text-right font-medium text-slate-900">{{ $project->client_name }}</dd>
                            </div>
                        @endif
                        @if ($project->published_at)
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-slate-500">Publicado</dt>
                                <dd class="text-right font-medium text-slate-900">{{ $project->published_at->timezone('America/Bogota')->translatedFormat('F Y') }}</dd>
                            </div>
                        @endif
                        @if ($project->website_url)
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-slate-500">Sitio</dt>
                                <dd class="text-right">
                                    <a href="{{ $project->website_url }}" target="_blank" rel="noopener noreferrer" class="font-medium text-accent-700 underline decoration-accent-200 underline-offset-2 hover:text-accent-600">
                                        {{ parse_url($project->website_url, PHP_URL_HOST) ?: 'Abrir sitio' }}
                                    </a>
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                    <h2 class="text-base font-semibold text-slate-900">¿Necesitas algo parecido?</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Cuéntame el objetivo de tu proyecto y revisamos el alcance con un siguiente paso concreto.
                    </p>
                    <a href="{{ route('quote') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-accent-700 transition hover:text-accent-600">
                        Cotizar mi proyecto
                        <x-ui.icon name="arrow-right" :size="16" />
                    </a>
                </div>
            </aside>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="border-t border-slate-200 bg-slate-50" aria-labelledby="otros-proyectos-title">
            <div class="mx-auto w-full max-w-7xl px-5 py-14 sm:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <h2 id="otros-proyectos-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                        Otros proyectos
                    </h2>
                    <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent-700 transition hover:text-accent-600">
                        Ver todos
                        <x-ui.icon name="arrow-right" :size="15" />
                    </a>
                </div>

                <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <li class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <a href="{{ $item->url() }}" class="block bg-slate-100" aria-label="Ver el proyecto {{ $item->title }}">
                                @if ($item->image)
                                    <img src="{{ $item->image->url(640) }}" alt="" width="{{ $item->image->width }}" height="{{ $item->image->height }}" loading="lazy" decoding="async" class="aspect-[16/10] w-full object-cover">
                                @else
                                    <div class="grid aspect-[16/10] place-items-center text-slate-400">
                                        <x-ui.icon name="globe" :size="30" />
                                    </div>
                                @endif
                            </a>
                            <div class="p-5">
                                @if ($item->category)
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-accent-700">{{ $item->category->name }}</p>
                                @endif
                                <h3 class="mt-2 text-base font-semibold text-slate-900">
                                    <a href="{{ $item->url() }}" class="transition hover:text-accent-700">{{ $item->title }}</a>
                                </h3>
                                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-slate-600">{{ $item->summary }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
@endsection
