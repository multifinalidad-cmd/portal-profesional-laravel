@extends('layouts.app')

@php
    $metaDescription = $page->metaDescription() ?: $site['seo']['description'];
    $pageUrl = $page->url();
    $blocks = $page->blocks;
@endphp

@section('title', $page->metaTitle())
@section('description', $metaDescription)
@section('canonical', $pageUrl)

@push('structured_data')
    @php
        $structuredData = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebPage',
                    '@id' => $pageUrl.'#page',
                    'url' => $pageUrl,
                    'name' => $page->metaTitle(),
                    'description' => $metaDescription,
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
                            'name' => $page->title,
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
                <li><span class="font-medium text-slate-900" aria-current="page">{{ $page->title }}</span></li>
            </ol>
        </nav>
    </div>

    <article>
        <header class="relative overflow-hidden border-b border-slate-200 bg-white">
            <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                <div class="absolute -right-32 -top-24 h-80 w-80 rounded-full bg-accent-50 blur-3xl"></div>
            </div>

            <div class="mx-auto w-full max-w-4xl px-5 py-14 sm:px-8 lg:py-16">
                <p class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-accent-600" aria-hidden="true"></span>
                    Página
                </p>

                <h1 class="mt-5 text-4xl font-semibold leading-[1.1] tracking-tight text-slate-900 sm:text-5xl">
                    {{ $page->title }}
                </h1>

                @if ($page->summary)
                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                        {{ $page->summary }}
                    </p>
                @endif
            </div>
        </header>

        <div class="mx-auto w-full max-w-4xl px-5 py-14 sm:px-8 lg:py-16">
            @if ($blocks->isEmpty())
                <p class="rounded-3xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm leading-relaxed text-slate-600">
                    Esta página todavía no tiene contenido publicado.
                </p>
            @else
                <div class="space-y-10">
                    @foreach ($blocks as $block)
                        @continue(! $block->hasContent())

                        @switch($block->type)
                            @case(\App\Enums\PageBlockType::Text)
                                <section @if ($block->title) aria-labelledby="bloque-{{ $block->id }}-title" @endif>
                                    @if ($block->title)
                                        <h2 id="bloque-{{ $block->id }}-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                                            {{ $block->title }}
                                        </h2>
                                    @endif
                                    @if ($block->content)
                                        <p class="mt-4 whitespace-pre-line text-base leading-relaxed text-slate-600">
                                            {{ $block->content }}
                                        </p>
                                    @endif
                                </section>
                                @break

                            @case(\App\Enums\PageBlockType::List)
                                @php
                                    $items = $block->items();
                                @endphp
                                <section @if ($block->title) aria-labelledby="bloque-{{ $block->id }}-title" @endif>
                                    @if ($block->title)
                                        <h2 id="bloque-{{ $block->id }}-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                                            {{ $block->title }}
                                        </h2>
                                    @endif
                                    @if ($items !== [])
                                        <ul class="mt-4 space-y-2.5">
                                            @foreach ($items as $item)
                                                <li class="flex items-start gap-2.5 text-base leading-relaxed text-slate-600">
                                                    <x-ui.icon name="check" :size="16" class="mt-1 shrink-0 text-accent-600" />
                                                    <span>{{ $item }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </section>
                                @break

                            @case(\App\Enums\PageBlockType::Image)
                                <figure class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                                    @if ($block->media)
                                        <img
                                            src="{{ $block->media->url(1280) }}"
                                            alt="{{ $block->imageAlt() }}"
                                            width="{{ $block->media->width }}"
                                            height="{{ $block->media->height }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="w-full object-cover"
                                        >
                                    @endif
                                    @if ($block->content)
                                        <figcaption class="border-t border-slate-100 px-5 py-3 text-sm leading-relaxed text-slate-500">
                                            {{ $block->content }}
                                        </figcaption>
                                    @endif
                                </figure>
                                @break

                            @case(\App\Enums\PageBlockType::Columns)
                                @php
                                    $columns = $block->columns();
                                @endphp
                                <section @if ($block->title) aria-labelledby="bloque-{{ $block->id }}-title" @endif>
                                    @if ($block->title)
                                        <h2 id="bloque-{{ $block->id }}-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                                            {{ $block->title }}
                                        </h2>
                                    @endif
                                    <div class="mt-4 grid gap-6 sm:grid-cols-2">
                                        @if ($columns['left'] !== '')
                                            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                                                <p class="whitespace-pre-line text-base leading-relaxed text-slate-600">{{ $columns['left'] }}</p>
                                            </div>
                                        @endif
                                        @if ($columns['right'] !== '')
                                            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                                                <p class="whitespace-pre-line text-base leading-relaxed text-slate-600">{{ $columns['right'] }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </section>
                                @break

                            @case(\App\Enums\PageBlockType::Faq)
                                @php
                                    $faqItems = $block->faqItems();
                                @endphp
                                <section @if ($block->title) aria-labelledby="bloque-{{ $block->id }}-title" @endif>
                                    @if ($block->title)
                                        <h2 id="bloque-{{ $block->id }}-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                                            {{ $block->title }}
                                        </h2>
                                    @endif
                                    <div class="mt-4 space-y-3">
                                        @foreach ($faqItems as $item)
                                            <details class="group rounded-2xl border border-slate-200 bg-white p-5">
                                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-base font-semibold text-slate-900">
                                                    <span>{{ $item['question'] }}</span>
                                                    <x-ui.icon name="chevron-down" :size="18" class="shrink-0 text-slate-500 transition group-open:rotate-180" />
                                                </summary>
                                                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                                                    {{ $item['answer'] }}
                                                </p>
                                            </details>
                                        @endforeach
                                    </div>
                                </section>
                                @break

                            @case(\App\Enums\PageBlockType::Gallery)
                                @php
                                    $gallery = $block->gallery();
                                @endphp
                                <section @if ($block->title) aria-labelledby="bloque-{{ $block->id }}-title" @endif>
                                    @if ($block->title)
                                        <h2 id="bloque-{{ $block->id }}-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                                            {{ $block->title }}
                                        </h2>
                                    @endif
                                    <ul class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                        @foreach ($gallery as $image)
                                            <li class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                                                <img
                                                    src="{{ $image->url(640) }}"
                                                    alt="{{ $image->alt ?: ($block->title ?: 'Imagen de la galería') }}"
                                                    width="{{ $image->width }}"
                                                    height="{{ $image->height }}"
                                                    loading="lazy"
                                                    decoding="async"
                                                    class="aspect-[4/3] w-full object-cover"
                                                >
                                            </li>
                                        @endforeach
                                    </ul>
                                </section>
                                @break

                            @case(\App\Enums\PageBlockType::Callout)
                                <aside class="rounded-3xl border border-accent-200 bg-accent-50 p-6 sm:p-8" @if ($block->title) aria-labelledby="bloque-{{ $block->id }}-title" @endif>
                                    <div class="flex items-start gap-3">
                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white text-accent-700 shadow-sm">
                                            <x-ui.icon name="spark" :size="20" />
                                        </span>
                                        <div>
                                            @if ($block->title)
                                                <h2 id="bloque-{{ $block->id }}-title" class="text-lg font-semibold tracking-tight text-slate-900">
                                                    {{ $block->title }}
                                                </h2>
                                            @endif
                                            @if ($block->content)
                                                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-700">
                                                    {{ $block->content }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </aside>
                                @break

                            @case(\App\Enums\PageBlockType::Cta)
                                @php
                                    $ctaLabel = $block->ctaLabel();
                                    $ctaUrl = $block->ctaUrl();
                                    $ctaIsExternal = $ctaUrl !== null && str_starts_with($ctaUrl, 'https://');
                                @endphp
                                <section class="rounded-3xl border border-slate-200 bg-slate-50 p-6 text-center sm:p-10" @if ($block->title) aria-labelledby="bloque-{{ $block->id }}-title" @endif>
                                    @if ($block->title)
                                        <h2 id="bloque-{{ $block->id }}-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                                            {{ $block->title }}
                                        </h2>
                                    @endif
                                    @if ($block->content)
                                        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-slate-600">
                                            {{ $block->content }}
                                        </p>
                                    @endif
                                    @if ($ctaLabel && $ctaUrl)
                                        <a
                                            href="{{ $ctaUrl }}"
                                            @if ($ctaIsExternal) target="_blank" rel="noopener noreferrer" @endif
                                            class="mt-6 inline-flex items-center gap-2 rounded-full bg-accent-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-700"
                                        >
                                            {{ $ctaLabel }}
                                            <x-ui.icon name="{{ $ctaIsExternal ? 'external-link' : 'arrow-right' }}" :size="16" />
                                        </a>
                                    @endif
                                </section>
                                @break
                        @endswitch
                    @endforeach
                </div>
            @endif
        </div>
    </article>
@endsection
