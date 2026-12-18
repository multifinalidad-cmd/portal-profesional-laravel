@extends('layouts.app')

@php
    $metaDescription = $service->seo_description
        ?: \Illuminate\Support\Str::limit(strip_tags($service->summary), 155);
    $benefits = $service->benefitList();
    $technologies = $service->technologyList();
@endphp

@section('title', $service->seo_title ?: $service->title)
@section('description', $metaDescription)

@push('structured_data')
    @php
        $pageUrl = $service->url();

        $serviceSchema = array_filter([
            '@type' => 'Service',
            '@id' => $pageUrl.'#service',
            'name' => $service->title,
            'description' => strip_tags($service->summary),
            'url' => $pageUrl,
            'image' => $service->image?->url(1280),
            'serviceType' => $service->category?->name,
            'inLanguage' => 'es-CO',
            'provider' => [
                '@type' => 'Organization',
                'name' => $site['brand'],
                'url' => route('home'),
            ],
        ], fn ($value): bool => filled($value));

        $structuredData = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebPage',
                    '@id' => $pageUrl.'#page',
                    'url' => $pageUrl,
                    'name' => $service->seo_title ?: $service->title,
                    'description' => $metaDescription,
                    'inLanguage' => 'es-CO',
                    'isPartOf' => [
                        '@type' => 'WebSite',
                        'name' => $site['brand'],
                        'url' => route('home'),
                    ],
                    'mainEntity' => ['@id' => $pageUrl.'#service'],
                ],
                $serviceSchema,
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
                        [
                            '@type' => 'ListItem',
                            'position' => 3,
                            'name' => $service->title,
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
                <li><a href="{{ route('services.index') }}" class="transition hover:text-slate-900">Servicios</a></li>
                <li aria-hidden="true">/</li>
                <li><span class="font-medium text-slate-900" aria-current="page">{{ $service->title }}</span></li>
            </ol>
        </nav>
    </div>

    <article>
        <header class="relative overflow-hidden border-b border-slate-200 bg-white">
            <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                <div class="absolute -right-32 -top-24 h-80 w-80 rounded-full bg-accent-50 blur-3xl"></div>
            </div>

            <div class="mx-auto grid w-full max-w-7xl gap-10 px-5 py-14 sm:px-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,0.9fr)] lg:items-center lg:py-16">
                <div>
                    @if ($service->category)
                        <p class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <span class="h-1.5 w-1.5 rounded-full bg-accent-600" aria-hidden="true"></span>
                            {{ $service->category->name }}
                        </p>
                    @endif

                    <h1 class="mt-5 text-4xl font-semibold leading-[1.08] tracking-tight text-slate-900 sm:text-5xl">
                        {{ $service->title }}
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                        {{ $service->summary }}
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a
                            href="{{ route('quote') }}"
                            class="inline-flex items-center gap-2 rounded-full bg-accent-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-700"
                        >
                            Cotizar este servicio
                            <x-ui.icon name="arrow-up-right" :size="16" />
                        </a>

                        @if ($service->cta_url)
                            <a
                                href="{{ $service->cta_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50"
                            >
                                {{ $service->cta_label ?: 'Más información' }}
                                <x-ui.icon name="external-link" :size="16" />
                            </a>
                        @endif
                    </div>
                </div>

                @if ($service->image)
                    <figure class="overflow-hidden rounded-3xl border border-slate-200 bg-slate-100 shadow-sm">
                        <img
                            src="{{ $service->image->url(1280) }}"
                            alt="Imagen del servicio {{ $service->title }}"
                            width="{{ $service->image->width }}"
                            height="{{ $service->image->height }}"
                            loading="eager"
                            decoding="async"
                            class="aspect-[16/10] w-full object-cover"
                        >
                    </figure>
                @else
                    <div class="flex flex-col justify-between rounded-3xl border border-slate-200 bg-gradient-to-br from-accent-50 via-white to-slate-100 p-8 shadow-sm">
                        <span class="grid h-14 w-14 place-items-center rounded-2xl bg-white text-accent-700 shadow-sm">
                            <x-ui.icon name="briefcase" :size="26" />
                        </span>

                        <div class="mt-10">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Servicio</p>
                            <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">
                                {{ $service->title }}
                            </p>
                            @if ($service->category)
                                <p class="mt-3 inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-600">
                                    <span class="h-1.5 w-1.5 rounded-full bg-accent-600" aria-hidden="true"></span>
                                    {{ $service->category->name }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </header>

        <div class="mx-auto grid w-full max-w-7xl gap-12 px-5 py-14 sm:px-8 lg:grid-cols-[minmax(0,1fr)_320px] lg:items-start lg:py-16">
            <div class="space-y-10">
                @if ($service->description)
                    <section aria-labelledby="descripcion-title">
                        <h2 id="descripcion-title" class="text-xl font-semibold tracking-tight text-slate-900">
                            En qué consiste
                        </h2>
                        <p class="mt-4 whitespace-pre-line text-base leading-relaxed text-slate-600">
                            {{ $service->description }}
                        </p>
                    </section>
                @endif

                @if ($benefits !== [])
                    <section aria-labelledby="beneficios-title">
                        <h2 id="beneficios-title" class="text-xl font-semibold tracking-tight text-slate-900">
                            Qué incluye
                        </h2>
                        <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach ($benefits as $benefit)
                                <li class="flex items-start gap-2.5 rounded-2xl border border-slate-200 bg-white p-3.5 text-sm leading-relaxed text-slate-600">
                                    <x-ui.icon name="check" :size="16" class="mt-0.5 shrink-0 text-accent-600" />
                                    <span>{{ $benefit }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($service->scope)
                    <section aria-labelledby="alcance-title">
                        <h2 id="alcance-title" class="text-xl font-semibold tracking-tight text-slate-900">
                            Alcance
                        </h2>
                        <p class="mt-4 whitespace-pre-line text-base leading-relaxed text-slate-600">
                            {{ $service->scope }}
                        </p>
                    </section>
                @endif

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

            <aside class="space-y-6" aria-label="Ficha del servicio">
                <div class="rounded-3xl border border-slate-200 bg-white p-6">
                    <h2 class="text-base font-semibold text-slate-900">Ficha rápida</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        @if ($service->category)
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-slate-500">Categoría</dt>
                                <dd class="text-right font-medium text-slate-900">{{ $service->category->name }}</dd>
                            </div>
                        @endif

                        @if ($technologies !== [])
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-slate-500">Tecnologías</dt>
                                <dd class="text-right font-medium text-slate-900">{{ count($technologies) }}</dd>
                            </div>
                        @endif

                        @if ($service->published_at)
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-slate-500">Publicado</dt>
                                <dd class="text-right font-medium text-slate-900">{{ $service->published_at->timezone('America/Bogota')->translatedFormat('F Y') }}</dd>
                            </div>
                        @endif

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-slate-500">Modalidad</dt>
                            <dd class="text-right font-medium text-slate-900">Remota</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                    <h2 class="text-base font-semibold text-slate-900">¿Hablamos de tu proyecto?</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Cuéntame el objetivo y el punto en el que estás. Revisamos el alcance y definimos un siguiente paso concreto.
                    </p>
                    <a href="{{ route('quote') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-accent-700 transition hover:text-accent-600">
                        Cotizar este servicio
                        <x-ui.icon name="arrow-right" :size="16" />
                    </a>
                </div>
            </aside>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="border-t border-slate-200 bg-slate-50" aria-labelledby="otros-servicios-title">
            <div class="mx-auto w-full max-w-7xl px-5 py-14 sm:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <h2 id="otros-servicios-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                        Otros servicios
                    </h2>
                    <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent-700 transition hover:text-accent-600">
                        Ver todos
                        <x-ui.icon name="arrow-right" :size="15" />
                    </a>
                </div>

                <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <li class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            @if ($item->image)
                                <img src="{{ $item->image->url(640) }}" alt="Imagen del servicio {{ $item->title }}" width="{{ $item->image->width }}" height="{{ $item->image->height }}" loading="lazy" decoding="async" class="aspect-[16/10] w-full object-cover">
                            @else
                                <div class="grid aspect-[16/10] place-items-center bg-gradient-to-br from-accent-50 via-white to-slate-100 text-accent-700">
                                    <x-ui.icon name="briefcase" :size="30" />
                                </div>
                            @endif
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
