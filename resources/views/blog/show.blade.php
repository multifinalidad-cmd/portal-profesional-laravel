@extends('layouts.app')

@php
    $metaDescription = $post->seo_description
        ?: \Illuminate\Support\Str::limit(strip_tags($post->excerpt), 155);
    $pageUrl = $post->url();
    $authorName = $post->author?->name;
    $body = $post->safeBody();
@endphp

@section('title', $post->seo_title ?: $post->title)
@section('description', $metaDescription)
@section('canonical', $pageUrl)

@push('structured_data')
    @php
        $author = $authorName
            ? ['@type' => 'Person', 'name' => $authorName]
            : ['@type' => 'Organization', 'name' => $site['brand'], 'url' => route('home')];

        $article = array_filter([
            '@type' => 'BlogPosting',
            '@id' => $pageUrl.'#article',
            'headline' => $post->title,
            'description' => $metaDescription,
            'url' => $pageUrl,
            'mainEntityOfPage' => ['@id' => $pageUrl],
            'image' => $post->cover?->url(1280),
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'inLanguage' => 'es-CO',
            'author' => $author,
            'publisher' => [
                '@type' => 'Organization',
                'name' => $site['brand'],
                'url' => route('home'),
                'logo' => $site['logo_light_url'],
            ],
            'articleSection' => $post->category?->name,
            'keywords' => $post->tags->pluck('name')->values()->all(),
            'timeRequired' => 'PT'.$post->readingTime().'M',
        ], fn ($value): bool => filled($value));

        $structuredData = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebPage',
                    '@id' => $pageUrl.'#page',
                    'url' => $pageUrl,
                    'name' => $post->seo_title ?: $post->title,
                    'description' => $metaDescription,
                    'inLanguage' => 'es-CO',
                    'isPartOf' => [
                        '@type' => 'WebSite',
                        'name' => $site['brand'],
                        'url' => route('home'),
                    ],
                    'mainEntity' => ['@id' => $pageUrl.'#article'],
                ],
                $article,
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
                            'name' => 'Blog',
                            'item' => route('blog.index'),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 3,
                            'name' => $post->title,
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
        <nav class="mx-auto w-full max-w-4xl px-5 py-4 sm:px-8" aria-label="Ruta de navegación">
            <ol class="flex flex-wrap items-center gap-1.5 text-xs text-slate-500">
                <li><a href="{{ route('home') }}" class="transition hover:text-slate-900">Inicio</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('blog.index') }}" class="transition hover:text-slate-900">Blog</a></li>
                <li aria-hidden="true">/</li>
                <li><span class="font-medium text-slate-900" aria-current="page">{{ $post->title }}</span></li>
            </ol>
        </nav>
    </div>

    <article>
        <header class="relative overflow-hidden border-b border-slate-200 bg-white">
            <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                <div class="absolute -right-40 -top-32 h-96 w-96 rounded-full bg-accent-50 blur-3xl"></div>
            </div>

            <div class="mx-auto w-full max-w-4xl px-5 py-12 sm:px-8 lg:py-16">
                @if ($post->category)
                    <p class="text-xs font-semibold uppercase tracking-wider text-accent-700">
                        {{ $post->category->name }}
                    </p>
                @endif

                <h1 class="mt-3 text-4xl font-semibold leading-[1.12] tracking-tight text-slate-900 sm:text-5xl">
                    {{ $post->title }}
                </h1>

                <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-600">
                    {{ $post->excerpt }}
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-slate-500">
                    <span class="font-medium text-slate-700">{{ $authorName ?: 'Redacción '.$site['brand'] }}</span>
                    @if ($post->published_at)
                        <span aria-hidden="true">·</span>
                        <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('d M Y') }}</time>
                    @endif
                    <span aria-hidden="true">·</span>
                    <span class="inline-flex items-center gap-1.5">
                        <x-ui.icon name="clock" :size="15" />
                        {{ $post->readingTime() }} min de lectura
                    </span>
                </div>
            </div>
        </header>

        @if ($post->cover)
            <div class="border-b border-slate-200 bg-slate-50">
                <div class="mx-auto w-full max-w-5xl px-5 py-8 sm:px-8">
                    <img
                        src="{{ $post->cover->url(1280) }}"
                        alt="{{ $post->cover->alt ?: '' }}"
                        width="{{ $post->cover->width }}"
                        height="{{ $post->cover->height }}"
                        class="aspect-[16/9] w-full rounded-3xl border border-slate-200 object-cover shadow-sm"
                    >
                </div>
            </div>
        @endif

        <div class="bg-white">
            <div class="mx-auto w-full max-w-4xl px-5 py-12 sm:px-8 lg:py-16">
                @if ($body !== '')
                    <div class="post-body">
                        {!! $body !!}
                    </div>
                @else
                    <p class="text-base leading-relaxed text-slate-600">
                        {{ $post->excerpt }}
                    </p>
                @endif

                @if ($post->tags->isNotEmpty())
                    <div class="mt-12 border-t border-slate-200 pt-6">
                        <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Etiquetas</h2>
                        <ul class="mt-3 flex flex-wrap gap-2">
                            @foreach ($post->tags as $tag)
                                <li>
                                    <a href="{{ route('blog.index', ['etiqueta' => $tag->slug]) }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-medium text-slate-600 transition hover:border-slate-300 hover:text-slate-900">
                                        #{{ $tag->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="border-y border-slate-200 bg-slate-50" aria-labelledby="relacionados-title">
            <div class="mx-auto w-full max-w-7xl px-5 py-14 sm:px-8 lg:py-16">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 id="relacionados-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                            Más artículos
                        </h2>
                        <p class="mt-1 text-sm text-slate-600">Otras notas publicadas en el blog.</p>
                    </div>
                    <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-accent-700 transition hover:text-accent-600">
                        Ver todos los artículos
                        <x-ui.icon name="arrow-right" :size="16" />
                    </a>
                </div>

                <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <li class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-slate-300 hover:shadow-md">
                            <a href="{{ $item->url() }}" class="block overflow-hidden bg-slate-100" aria-label="Leer {{ $item->title }}">
                                @if ($item->cover)
                                    <img
                                        src="{{ $item->cover->url(640) }}"
                                        alt="{{ $item->cover->alt ?: '' }}"
                                        width="{{ $item->cover->width }}"
                                        height="{{ $item->cover->height }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-[1.02]"
                                    >
                                @else
                                    <div class="grid aspect-[16/10] w-full place-items-center bg-gradient-to-br from-accent-50 to-white text-accent-700">
                                        <x-ui.icon name="layers" :size="32" />
                                    </div>
                                @endif
                            </a>

                            <div class="flex flex-1 flex-col p-5">
                                @if ($item->category)
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-accent-700">{{ $item->category->name }}</p>
                                @endif
                                <h3 class="mt-2 text-base font-semibold leading-snug text-slate-900">
                                    <a href="{{ $item->url() }}" class="transition hover:text-accent-700">{{ $item->title }}</a>
                                </h3>
                                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-slate-600">{{ $item->excerpt }}</p>
                                <a href="{{ $item->url() }}" class="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-semibold text-accent-700 transition hover:text-accent-600">
                                    Leer artículo
                                    <x-ui.icon name="arrow-right" :size="15" />
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    <section class="bg-white" aria-labelledby="blog-detalle-cta-title">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-start justify-between gap-6 px-5 py-14 sm:px-8 lg:flex-row lg:items-center">
            <div>
                <h2 id="blog-detalle-cta-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                    ¿Quieres aplicar esto en tu sitio?
                </h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600">
                    Cuéntame qué necesitas y revisamos el siguiente paso, sin compromiso.
                </p>
            </div>
            <a href="{{ route('quote') }}" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-accent-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-700">
                Cotizar mi proyecto
                <x-ui.icon name="arrow-up-right" :size="16" />
            </a>
        </div>
    </section>
@endsection
