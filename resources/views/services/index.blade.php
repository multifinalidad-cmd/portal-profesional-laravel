@extends('layouts.app')

@php
    $servicesSection = $site['sections']->get('services');
    $pageTitle = $servicesSection?->title ?: 'Servicios';
    $pageSubtitle = $servicesSection?->subtitle
        ?: 'Diseño y desarrollo de sitios web, tiendas en línea y aplicaciones a medida, con contenido administrable y soporte técnico.';

    $canonical = route('services.index', $activeCategory ? ['categoria' => $activeCategory->slug] : []);

    if ($services->currentPage() > 1) {
        $canonical .= (str_contains($canonical, '?') ? '&' : '?').'page='.$services->currentPage();
    }
@endphp

@section('title', $pageTitle)
@section('description', \Illuminate\Support\Str::limit(strip_tags($pageSubtitle), 155))
@section('canonical', $canonical)

@push('structured_data')
    @php
        $items = $services->getCollection()
            ->values()
            ->map(fn ($service, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $service->title,
                'url' => $service->url(),
            ])
            ->all();

        $structuredData = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollectionPage',
                    '@id' => route('services.index').'#page',
                    'url' => route('services.index'),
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
                            'name' => 'Servicios',
                            'item' => route('services.index'),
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
    <section class="relative overflow-hidden border-b border-slate-200 bg-white" aria-labelledby="servicios-title">
        <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
            <div class="absolute -right-32 -top-24 h-80 w-80 rounded-full bg-accent-50 blur-3xl"></div>
        </div>

        <div class="mx-auto w-full max-w-7xl px-5 py-16 sm:px-8 lg:py-20">
            <p class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-slate-600">
                <span class="h-1.5 w-1.5 rounded-full bg-accent-600" aria-hidden="true"></span>
                Servicios
            </p>

            <h1 id="servicios-title" class="mt-5 max-w-3xl text-4xl font-semibold leading-[1.1] tracking-tight text-slate-900 sm:text-5xl">
                {{ $pageTitle }}
            </h1>

            <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                {{ $pageSubtitle }}
            </p>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-slate-50" aria-labelledby="lista-servicios-title">
        <div class="mx-auto w-full max-w-7xl px-5 py-14 sm:px-8 lg:py-16">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h2 id="lista-servicios-title" class="text-xl font-semibold tracking-tight text-slate-900">
                        Servicios disponibles
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        {{ $services->total() }} {{ $services->total() === 1 ? 'servicio' : 'servicios' }}
                        @if ($activeCategory)
                            en {{ $activeCategory->name }}
                        @endif
                    </p>
                </div>

                @if ($categories->isNotEmpty())
                    <nav aria-label="Filtrar servicios por categoría" class="flex flex-wrap gap-2">
                        <a
                            href="{{ route('services.index') }}"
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
                                href="{{ route('services.index', ['categoria' => $category->slug]) }}"
                                @class([
                                    'inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition',
                                    'border-slate-900 bg-slate-900 text-white' => $activeCategory?->is($category),
                                    'border-slate-300 bg-white text-slate-700 hover:border-slate-400 hover:bg-slate-50' => ! $activeCategory?->is($category),
                                ])
                                @if ($activeCategory?->is($category)) aria-current="page" @endif
                            >
                                {{ $category->name }}
                                <span class="font-mono text-[10px] opacity-70">{{ $category->services_count }}</span>
                            </a>
                        @endforeach
                    </nav>
                @endif
            </div>

            @if ($services->isEmpty())
                <div class="mt-10 rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-500">
                        <x-ui.icon name="briefcase" :size="22" />
                    </span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900">Todavía no hay servicios en esta categoría</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-600">
                        Los servicios se publican desde el panel cuando están verificados. Puedes ver todas las categorías o volver al inicio.
                    </p>
                    <a href="{{ route('services.index') }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-accent-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-accent-700">
                        Ver todos los servicios
                        <x-ui.icon name="arrow-right" :size="16" />
                    </a>
                </div>
            @else
                <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($services as $service)
                        @php
                            $benefits = $service->benefitList();
                            $isSolid = $loop->index % 2 === 0;
                        @endphp
                        <li @class([
                            'group flex h-full flex-col overflow-hidden rounded-3xl border shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg',
                            'border-accent-600 bg-accent-600 hover:bg-accent-700' => $isSolid,
                            'border-accent-100 bg-white hover:border-accent-200' => ! $isSolid,
                        ])>
                            @if ($service->image)
                                <img
                                    src="{{ $service->image->url(640) }}"
                                    alt=""
                                    width="{{ $service->image->width }}"
                                    height="{{ $service->image->height }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-[1.02]"
                                >
                            @else
                                <div @class([
                                    'flex items-center gap-3 border-b px-5 py-4',
                                    'border-white/15 bg-white/10' => $isSolid,
                                    'border-accent-100 bg-gradient-to-r from-accent-50 to-white' => ! $isSolid,
                                ])>
                                    <span @class([
                                        'grid h-10 w-10 place-items-center rounded-xl',
                                        'bg-white/15 text-white ring-1 ring-white/20' => $isSolid,
                                        'bg-white text-accent-700 shadow-sm' => ! $isSolid,
                                    ])>
                                        <x-ui.icon name="briefcase" :size="18" />
                                    </span>
                                    <span @class([
                                        'text-[11px] font-semibold uppercase tracking-wider',
                                        'text-white/90' => $isSolid,
                                        'text-slate-500' => ! $isSolid,
                                    ])>
                                        {{ $service->category?->name ?? 'Servicio' }}
                                    </span>
                                </div>
                            @endif

                            <div class="flex flex-1 flex-col p-5">
                                @if ($service->image && $service->category)
                                    <p @class([
                                        'text-[11px] font-semibold uppercase tracking-wider',
                                        'text-white/90' => $isSolid,
                                        'text-accent-700' => ! $isSolid,
                                    ])>
                                        {{ $service->category->name }}
                                    </p>
                                @endif

                                <h3 @class([
                                    'mt-2 text-lg font-semibold leading-snug',
                                    'text-white' => $isSolid,
                                    'text-slate-900' => ! $isSolid,
                                ])>
                                    <a href="{{ $service->url() }}" @class([
                                        'transition',
                                        'hover:text-accent-100' => $isSolid,
                                        'hover:text-accent-700' => ! $isSolid,
                                    ])>
                                        {{ $service->title }}
                                    </a>
                                </h3>

                                <p @class([
                                    'mt-2 line-clamp-3 text-sm leading-relaxed',
                                    'text-white/90' => $isSolid,
                                    'text-slate-600' => ! $isSolid,
                                ])>
                                    {{ $service->summary }}
                                </p>

                                @if ($benefits !== [])
                                    <ul class="mt-4 space-y-1.5">
                                        @foreach (array_slice($benefits, 0, 3) as $benefit)
                                            <li @class([
                                                'flex items-start gap-2 text-xs',
                                                'text-white/90' => $isSolid,
                                                'text-slate-600' => ! $isSolid,
                                            ])>
                                                <x-ui.icon name="check" :size="14" class="mt-0.5 shrink-0 {{ $isSolid ? 'text-accent-100' : 'text-accent-600' }}" />
                                                <span>{{ $benefit }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                <div @class([
                                    'mt-auto flex items-center justify-between gap-3 border-t pt-4',
                                    'border-white/15' => $isSolid,
                                    'border-slate-100' => ! $isSolid,
                                ])>
                                    <a href="{{ $service->url() }}" class="inline-flex items-center gap-1.5 text-sm font-semibold transition {{ $isSolid ? 'text-white hover:text-accent-100' : 'text-accent-700 hover:text-accent-600' }}">
                                        Ver servicio
                                        <x-ui.icon name="arrow-right" :size="15" />
                                    </a>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                @if ($services->hasPages())
                    <div class="mt-10">
                        {{ $services->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>

    <section class="bg-white" aria-labelledby="servicios-cta-title">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-start justify-between gap-6 px-5 py-14 sm:px-8 lg:flex-row lg:items-center">
            <div>
                <h2 id="servicios-cta-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                    ¿No sabes qué servicio necesitas?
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
