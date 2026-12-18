@extends('layouts.app')

@php
    $projectsSection = $site['sections']->get('projects');
    $pageTitle = $projectsSection?->title ?: 'Proyectos';
    $pageSubtitle = $projectsSection?->subtitle
        ?: 'Sitios web y aplicaciones reales, con enlace al proyecto publicado y una descripción tomada de cada sitio.';
@endphp

@php
    $canonical = route('projects.index', $activeCategory ? ['categoria' => $activeCategory->slug] : []);

    if ($projects->currentPage() > 1) {
        $canonical .= (str_contains($canonical, '?') ? '&' : '?').'page='.$projects->currentPage();
    }
@endphp

@section('title', $pageTitle)
@section('description', \Illuminate\Support\Str::limit(strip_tags($pageSubtitle), 155))
@section('canonical', $canonical)

@push('structured_data')
    @php
        $items = $projects->getCollection()
            ->values()
            ->map(fn ($project, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $project->title,
                'url' => $project->url(),
            ])
            ->all();

        $structuredData = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollectionPage',
                    '@id' => route('projects.index').'#page',
                    'url' => route('projects.index'),
                    'name' => $pageTitle,
                    'description' => strip_tags($pageSubtitle),
                    'inLanguage' => 'es-CO',
                    'isPartOf' => [
                        '@type' => 'WebSite',
                        'name' => $site['brand'],
                        'url' => route('home'),
                    ],
                ],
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
                    ],
                ],
                [
                    '@type' => 'ItemList',
                    'itemListElement' => $items,
                ],
            ],
        ];
    @endphp

    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200 bg-white" aria-labelledby="proyectos-title">
        <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
            <div class="absolute -right-32 -top-24 h-80 w-80 rounded-full bg-accent-50 blur-3xl"></div>
        </div>

        <div class="mx-auto w-full max-w-7xl px-5 py-16 sm:px-8 lg:py-20">
            <p class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-slate-600">
                <span class="h-1.5 w-1.5 rounded-full bg-accent-600" aria-hidden="true"></span>
                Portafolio
            </p>

            <h1 id="proyectos-title" class="mt-5 max-w-3xl text-4xl font-semibold leading-[1.1] tracking-tight text-slate-900 sm:text-5xl">
                {{ $pageTitle }}
            </h1>

            <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                {{ $pageSubtitle }}
            </p>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-slate-50" aria-labelledby="lista-proyectos-title">
        <div class="mx-auto w-full max-w-7xl px-5 py-14 sm:px-8 lg:py-16">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h2 id="lista-proyectos-title" class="text-xl font-semibold tracking-tight text-slate-900">
                        Proyectos publicados
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        {{ $projects->total() }} {{ $projects->total() === 1 ? 'proyecto' : 'proyectos' }}
                        @if ($activeCategory)
                            en {{ $activeCategory->name }}
                        @endif
                    </p>
                </div>

                @if ($categories->isNotEmpty())
                    <nav aria-label="Filtrar proyectos por categoría" class="flex flex-wrap gap-2">
                        <a
                            href="{{ route('projects.index') }}"
                            @class([
                                'inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition',
                                'border-slate-900 bg-slate-900 text-white' => ! $activeCategory,
                                'border-slate-300 bg-white text-slate-700 hover:border-slate-400 hover:bg-slate-50' => $activeCategory,
                            ])
                            @if (! $activeCategory) aria-current="page" @endif
                        >
                            Todos
                        </a>
                        @foreach ($categories as $category)
                            <a
                                href="{{ route('projects.index', ['categoria' => $category->slug]) }}"
                                @class([
                                    'inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition',
                                    'border-slate-900 bg-slate-900 text-white' => $activeCategory?->is($category),
                                    'border-slate-300 bg-white text-slate-700 hover:border-slate-400 hover:bg-slate-50' => ! $activeCategory?->is($category),
                                ])
                                @if ($activeCategory?->is($category)) aria-current="page" @endif
                            >
                                {{ $category->name }}
                                <span class="font-mono text-[10px] opacity-70">{{ $category->projects_count }}</span>
                            </a>
                        @endforeach
                    </nav>
                @endif
            </div>

            @if ($projects->isEmpty())
                <div class="mt-10 rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-500">
                        <x-ui.icon name="layers" :size="22" />
                    </span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900">Todavía no hay proyectos en esta categoría</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-600">
                        Los proyectos se publican desde el panel cuando están verificados. Puedes ver todas las categorías o volver al inicio.
                    </p>
                    <a href="{{ route('projects.index') }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-accent-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-accent-700">
                        Ver todos los proyectos
                        <x-ui.icon name="arrow-right" :size="16" />
                    </a>
                </div>
            @else
                <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $project)
                        <li class="group flex h-full flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:border-slate-300 hover:shadow-md">
                            <a href="{{ $project->url() }}" class="block overflow-hidden bg-slate-100" aria-label="Ver el proyecto {{ $project->title }}">
                                @if ($project->image)
                                    <img
                                        src="{{ $project->image->url(640) }}"
                                        alt=""
                                        width="{{ $project->image->width }}"
                                        height="{{ $project->image->height }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-[1.02]"
                                    >
                                @else
                                    <div class="grid aspect-[16/10] w-full place-items-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400">
                                        <x-ui.icon name="globe" :size="36" />
                                    </div>
                                @endif
                            </a>

                            <div class="flex flex-1 flex-col p-5">
                                @if ($project->category)
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-accent-700">
                                        {{ $project->category->name }}
                                    </p>
                                @endif

                                <h3 class="mt-2 text-lg font-semibold leading-snug text-slate-900">
                                    <a href="{{ $project->url() }}" class="transition hover:text-accent-700">
                                        {{ $project->title }}
                                    </a>
                                </h3>

                                <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600">
                                    {{ $project->summary }}
                                </p>

                                <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                    <a href="{{ $project->url() }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent-700 transition hover:text-accent-600">
                                        Ver proyecto
                                        <x-ui.icon name="arrow-right" :size="15" />
                                    </a>

                                    @if ($project->website_url)
                                        <a
                                            href="{{ $project->website_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1 text-xs font-medium text-slate-500 transition hover:text-slate-900"
                                        >
                                            Sitio
                                            <x-ui.icon name="external-link" :size="13" />
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                @if ($projects->hasPages())
                    <div class="mt-10">
                        {{ $projects->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>

    <section class="bg-white" aria-labelledby="proyectos-cta-title">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-start justify-between gap-6 px-5 py-14 sm:px-8 lg:flex-row lg:items-center">
            <div>
                <h2 id="proyectos-cta-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                    ¿Tienes un proyecto similar en mente?
                </h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600">
                    Cuéntame el objetivo y el punto en el que estás. Te responderé con preguntas concretas y un siguiente paso.
                </p>
            </div>
            <a href="{{ route('quote') }}" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-accent-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-700">
                Cotizar mi proyecto
                <x-ui.icon name="arrow-up-right" :size="16" />
            </a>
        </div>
    </section>
@endsection
