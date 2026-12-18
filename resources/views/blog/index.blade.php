@extends('layouts.app')

@php
    $blogSection = $site['sections']->get('blog');
    $pageTitle = $blogSection?->title ?: 'Blog';
    $pageSubtitle = $blogSection?->subtitle
        ?: 'Notas sobre tecnología, desarrollo web e inteligencia artificial.';

    $canonicalParams = array_filter([
        'categoria' => $activeCategory?->slug,
        'etiqueta' => $activeTag?->slug,
        'buscar' => $search !== '' ? $search : null,
    ], fn ($value): bool => filled($value));

    $canonical = route('blog.index', $canonicalParams);

    if ($posts->currentPage() > 1) {
        $canonical .= (str_contains($canonical, '?') ? '&' : '?').'page='.$posts->currentPage();
    }
@endphp

@section('title', $pageTitle)
@section('description', \Illuminate\Support\Str::limit(strip_tags($pageSubtitle), 155))
@section('canonical', $canonical)

@if ($search !== '')
    @section('robots', 'noindex, follow')
@endif

@push('structured_data')
    @php
        $items = $posts->getCollection()
            ->values()
            ->map(fn ($post, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $post->title,
                'url' => $post->url(),
            ])
            ->all();

        $structuredData = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollectionPage',
                    '@id' => route('blog.index').'#page',
                    'url' => route('blog.index'),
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
                            'name' => 'Blog',
                            'item' => route('blog.index'),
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
    <section class="relative overflow-hidden border-b border-slate-200 bg-white" aria-labelledby="blog-title">
        <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
            <div class="absolute -right-32 -top-24 h-80 w-80 rounded-full bg-accent-50 blur-3xl"></div>
        </div>

        <div class="mx-auto w-full max-w-7xl px-5 py-16 sm:px-8 lg:py-20">
            <p class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-slate-600">
                <span class="h-1.5 w-1.5 rounded-full bg-accent-600" aria-hidden="true"></span>
                Blog
            </p>

            <h1 id="blog-title" class="mt-5 max-w-3xl text-4xl font-semibold leading-[1.1] tracking-tight text-slate-900 sm:text-5xl">
                {{ $pageTitle }}
            </h1>

            <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                {{ $pageSubtitle }}
            </p>

            <form method="get" action="{{ route('blog.index') }}" class="mt-8 max-w-xl" role="search">
                @if ($activeCategory)
                    <input type="hidden" name="categoria" value="{{ $activeCategory->slug }}">
                @endif
                @if ($activeTag)
                    <input type="hidden" name="etiqueta" value="{{ $activeTag->slug }}">
                @endif

                <label for="buscar" class="block text-sm font-semibold text-slate-700">Buscar en el blog</label>
                <div class="mt-2 flex gap-2">
                    <input
                        id="buscar"
                        type="search"
                        name="buscar"
                        value="{{ $search }}"
                        placeholder="IA, seguridad, derechos de autor…"
                        maxlength="100"
                        class="w-full rounded-full border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-accent-600 focus:outline-none focus:ring-2 focus:ring-accent-100"
                    >
                    <button type="submit" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-900">
                        Buscar
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-slate-50" aria-labelledby="lista-articulos-title">
        <div class="mx-auto w-full max-w-7xl px-5 py-14 sm:px-8 lg:py-16">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h2 id="lista-articulos-title" class="text-xl font-semibold tracking-tight text-slate-900">
                        Artículos publicados
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        {{ $posts->total() }} {{ $posts->total() === 1 ? 'artículo' : 'artículos' }}
                        @if ($activeCategory)
                            en {{ $activeCategory->name }}
                        @endif
                        @if ($activeTag)
                            con la etiqueta {{ $activeTag->name }}
                        @endif
                        @if ($search !== '')
                            para «{{ $search }}»
                        @endif
                    </p>
                </div>

                @if ($categories->isNotEmpty())
                    <nav aria-label="Filtrar artículos por categoría" class="flex flex-wrap gap-2">
                        <a
                            href="{{ route('blog.index') }}"
                            @class([
                                'inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition',
                                'border-slate-900 bg-slate-900 text-white' => ! $activeCategory,
                                'border-slate-300 bg-white text-slate-700 hover:border-slate-400 hover:bg-slate-50' => $activeCategory,
                            ])
                            @if (! $activeCategory) aria-current="page" @endif
                        >
                            Todas
                        </a>
                        @foreach ($categories as $category)
                            <a
                                href="{{ route('blog.index', ['categoria' => $category->slug]) }}"
                                @class([
                                    'inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition',
                                    'border-slate-900 bg-slate-900 text-white' => $activeCategory?->is($category),
                                    'border-slate-300 bg-white text-slate-700 hover:border-slate-400 hover:bg-slate-50' => ! $activeCategory?->is($category),
                                ])
                                @if ($activeCategory?->is($category)) aria-current="page" @endif
                            >
                                {{ $category->name }}
                                <span class="font-mono text-[10px] opacity-70">{{ $category->posts_count }}</span>
                            </a>
                        @endforeach
                    </nav>
                @endif
            </div>

            @if ($tags->isNotEmpty())
                <nav aria-label="Filtrar artículos por etiqueta" class="mt-5 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Etiquetas</span>
                    @foreach ($tags->take(12) as $tag)
                        <a
                            href="{{ route('blog.index', ['etiqueta' => $tag->slug]) }}"
                            @class([
                                'inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-medium transition',
                                'border-accent-600 bg-accent-50 text-accent-700' => $activeTag?->is($tag),
                                'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900' => ! $activeTag?->is($tag),
                            ])
                            @if ($activeTag?->is($tag)) aria-current="page" @endif
                        >
                            #{{ $tag->name }}
                        </a>
                    @endforeach
                </nav>
            @endif

            @if ($posts->isEmpty())
                <div class="mt-10 rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-500">
                        <x-ui.icon name="layers" :size="22" />
                    </span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900">
                        @if ($search !== '')
                            No encontramos artículos para «{{ $search }}»
                        @else
                            Todavía no hay artículos publicados
                        @endif
                    </h3>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-600">
                        Los artículos se publican desde el panel cuando están revisados. No se muestran borradores ni contenido de ejemplo como si fuera real.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                        @if ($activeCategory || $activeTag || $search !== '')
                            <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 rounded-full bg-accent-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-accent-700">
                                Ver todos los artículos
                                <x-ui.icon name="arrow-right" :size="16" />
                            </a>
                        @endif
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                            Volver al inicio
                            <x-ui.icon name="arrow-left" :size="16" />
                        </a>
                    </div>
                </div>
            @else
                <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <li class="group flex h-full flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:border-slate-300 hover:shadow-md">
                            <a href="{{ $post->url() }}" class="block overflow-hidden bg-slate-100" aria-label="Leer {{ $post->title }}">
                                @if ($post->cover)
                                    <img
                                        src="{{ $post->cover->url(640) }}"
                                        alt="{{ $post->cover->alt ?: '' }}"
                                        width="{{ $post->cover->width }}"
                                        height="{{ $post->cover->height }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-[1.02]"
                                    >
                                @else
                                    <div class="grid aspect-[16/10] w-full place-items-center bg-gradient-to-br from-accent-50 to-white text-accent-700">
                                        <x-ui.icon name="layers" :size="36" />
                                    </div>
                                @endif
                            </a>

                            <div class="flex flex-1 flex-col p-5">
                                @if ($post->category)
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-accent-700">
                                        {{ $post->category->name }}
                                    </p>
                                @endif

                                <h3 class="mt-2 text-lg font-semibold leading-snug text-slate-900">
                                    <a href="{{ $post->url() }}" class="transition hover:text-accent-700">
                                        {{ $post->title }}
                                    </a>
                                </h3>

                                <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600">
                                    {{ $post->excerpt }}
                                </p>

                                <div class="mt-auto flex flex-wrap items-center gap-x-3 gap-y-1 pt-5 text-xs text-slate-500">
                                    @if ($post->published_at)
                                        <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('d M Y') }}</time>
                                    @endif
                                    <span class="inline-flex items-center gap-1">
                                        <x-ui.icon name="clock" :size="13" />
                                        {{ $post->readingTime() }} min de lectura
                                    </span>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                @if ($posts->hasPages())
                    <div class="mt-10">
                        {{ $posts->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>

    <section class="bg-white" aria-labelledby="blog-cta-title">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-start justify-between gap-6 px-5 py-14 sm:px-8 lg:flex-row lg:items-center">
            <div>
                <h2 id="blog-cta-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                    ¿Necesitas resolver algo parecido?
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
