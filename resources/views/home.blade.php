@extends('layouts.app')

@php
    $profile = $site['profile'];
    $photo = $profile?->photo;
    $sections = $site['sections'];

    $resolveRoute = function (?string $name, string $fallback): string {
        return $name && \Illuminate\Support\Facades\Route::has($name) ? route($name) : route($fallback);
    };

    $heroPrimaryUrl = $resolveRoute($site['hero_primary_route'], 'quote');
    $heroSecondaryUrl = $resolveRoute($site['hero_secondary_route'], 'profile');
    $ctaUrl = $resolveRoute($site['cta_route'], 'quote');

    // Alterna blanco y tinte de acento entre las secciones que realmente se renderizan.
    $surfaceMap = [];
    $nextIsTint = false;

    foreach ($sections as $key => $section) {
        $renders = match ($key) {
            'hero', 'contact' => true,
            'profile' => (bool) $profile,
            'benefits', 'process', 'faq' => ($site['blocks'][$key] ?? collect())->isNotEmpty(),
            'services' => ($featuredServices ?? collect())->isNotEmpty(),
            'projects' => ($homeProjects ?? collect())->isNotEmpty(),
            'blog' => ($latestPosts ?? collect())->isNotEmpty(),
            default => false,
        };

        if (! $renders) {
            continue;
        }

        if ($key === 'contact') {
            $surfaceMap[$key] = 'dark';

            continue;
        }

        $surfaceMap[$key] = $nextIsTint ? 'tint' : 'white';
        $nextIsTint = ! $nextIsTint;
    }

    // Las preguntas frecuentes llevan una banda propia, más marcada que el tinte normal.
    if (array_key_exists('faq', $surfaceMap)) {
        $surfaceMap['faq'] = 'faq';
    }
@endphp

@push('structured_data')
    @php
        $organization = array_filter([
            '@type' => 'ProfessionalService',
            'name' => $site['brand'],
            'url' => route('home'),
            'description' => $site['description'],
            'email' => $site['email'],
            'telephone' => $site['phone'],
            'areaServed' => $site['location'],
            'logo' => $site['logo_light_url'],
            'sameAs' => array_values(array_map(fn (array $social): string => $social['url'], $site['socials'])),
        ], fn ($value): bool => filled($value));

        $graph = [
            $organization,
            [
                '@type' => 'WebSite',
                'name' => $site['brand'],
                'url' => route('home'),
                'inLanguage' => 'es-CO',
            ],
        ];

        $faqBlocks = $sections->has('faq') ? ($site['blocks']['faq'] ?? collect()) : collect();

        $questions = $faqBlocks
            ->filter(fn ($item): bool => filled($item->title) && filled($item->description))
            ->map(fn ($item): array => [
                '@type' => 'Question',
                'name' => $item->title,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => strip_tags((string) $item->description),
                ],
            ])
            ->values()
            ->all();

        if ($questions !== []) {
            $graph[] = [
                '@type' => 'FAQPage',
                'mainEntity' => $questions,
            ];
        }

        $featuredItems = collect($featuredProjects ?? [])
            ->values()
            ->map(fn ($project, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $project->title,
                'url' => $project->url(),
            ])
            ->all();

        if ($featuredItems !== []) {
            $graph[] = [
                '@type' => 'ItemList',
                'name' => 'Proyectos destacados',
                'itemListElement' => $featuredItems,
            ];
        }

        $featuredServiceItems = collect($featuredServices ?? [])
            ->values()
            ->map(fn ($service, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $service->title,
                'url' => $service->url(),
            ])
            ->all();

        if ($featuredServiceItems !== []) {
            $graph[] = [
                '@type' => 'ItemList',
                'name' => 'Servicios destacados',
                'itemListElement' => $featuredServiceItems,
            ];
        }

        $structuredData = [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    @endphp

    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

@section('content')
    @foreach ($sections as $key => $section)
        @php
            $surfaceClass = match ($surfaceMap[$key] ?? 'white') {
                'tint' => 'home-surface-tint',
                'faq' => 'home-surface-faq',
                default => 'bg-white',
            };
        @endphp

        @switch($key)
            @case('hero')
                <section class="relative overflow-hidden border-b border-slate-200 bg-white" aria-labelledby="hero-title">
                    <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                        <div class="absolute inset-0 bg-[linear-gradient(to_bottom,#ffffff,transparent_55%)]"></div>
                        <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full bg-accent-50 blur-3xl"></div>
                        <div class="absolute -left-40 top-40 h-80 w-80 rounded-full bg-slate-100 blur-3xl"></div>
                    </div>

                    <div class="mx-auto grid w-full max-w-7xl gap-14 px-5 py-20 sm:px-8 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)] lg:items-center lg:py-28">
                        <div>
                            @if (filled($site['hero_eyebrow']))
                                <p class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-slate-600">
                                    <span class="h-1.5 w-1.5 rounded-full bg-accent-600" aria-hidden="true"></span>
                                    {{ $site['hero_eyebrow'] }}
                                </p>
                            @endif

                            <h1 id="hero-title" class="mt-6 max-w-2xl text-4xl font-semibold leading-[1.1] tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                                {{ $site['hero_title'] }}
                            </h1>

                            <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg">
                                {{ $site['hero_description'] }}
                            </p>

                            <div class="mt-9 flex flex-wrap items-center gap-3">
                                @if (filled($site['hero_primary_label']))
                                    <a href="{{ $heroPrimaryUrl }}" class="inline-flex items-center gap-2 rounded-full bg-accent-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600">
                                        {{ $site['hero_primary_label'] }}
                                        <x-ui.icon name="arrow-up-right" :size="17" />
                                    </a>
                                @endif

                                @if (filled($site['hero_secondary_label']))
                                    <a href="{{ $heroSecondaryUrl }}" class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600">
                                        {{ $site['hero_secondary_label'] }}
                                        <x-ui.icon name="arrow-right" :size="17" />
                                    </a>
                                @endif
                            </div>

                            @if ($site['is_placeholder'])
                                <p class="mt-8 max-w-xl rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-relaxed text-amber-900">
                                    <strong class="font-semibold">Sitio en construcción.</strong>
                                    La identidad profesional se publicará desde el panel de administración. Mientras tanto no se muestran datos, proyectos ni métricas inventadas.
                                </p>
                            @endif
                        </div>

                        @if ($photo && $profile)
                            <div class="relative mx-auto w-full max-w-sm">
                                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-slate-100 shadow-2xl shadow-slate-900/10">
                                    <img
                                        src="{{ $photo->url(960) }}"
                                        alt="{{ $photo->alt ?: $profile->full_name }}"
                                        @if ($photo->width) width="{{ $photo->width }}" @endif
                                        @if ($photo->height) height="{{ $photo->height }}" @endif
                                        class="aspect-[4/5] w-full object-cover"
                                        loading="eager"
                                        fetchpriority="high"
                                    >
                                </div>

                                <div class="absolute -bottom-5 left-4 right-4 rounded-2xl border border-slate-200 bg-white/95 p-4 shadow-lg backdrop-blur">
                                    <p class="text-sm font-semibold text-slate-900">{{ $profile->full_name }}</p>
                                    @if ($profile->headline)
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $profile->headline }}</p>
                                    @endif
                                    @if ($profile->availability)
                                        <p class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-accent-50 px-2.5 py-1 text-[11px] font-semibold text-accent-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-accent-600" aria-hidden="true"></span>
                                            {{ $profile->availability }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="relative" aria-hidden="true">
                                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-slate-900 shadow-2xl shadow-slate-900/10">
                                    <div class="flex items-center gap-2 border-b border-white/10 px-5 py-3.5">
                                        <span class="flex gap-1.5">
                                            <span class="h-2.5 w-2.5 rounded-full bg-slate-600"></span>
                                            <span class="h-2.5 w-2.5 rounded-full bg-slate-600"></span>
                                            <span class="h-2.5 w-2.5 rounded-full bg-slate-600"></span>
                                        </span>
                                        <span class="ml-2 font-mono text-[11px] text-slate-400">app/Domain/Project.php</span>
                                    </div>
                                    <pre class="overflow-x-auto p-6 font-mono text-[13px] leading-relaxed text-slate-300"><code><span class="text-slate-400">&lt;?php</span>

<span class="text-slate-400">declare(strict_types=1);</span>

<span class="text-accent-200">final class</span> <span class="text-white">Project</span>
{
    <span class="text-accent-200">public function</span> <span class="text-white">__construct</span>(
        <span class="text-accent-200">public readonly</span> <span class="text-white">string</span> $title,
        <span class="text-accent-200">public readonly</span> <span class="text-white">string</span> $slug,
        <span class="text-accent-200">public readonly ?</span><span class="text-white">string</span> $summary,
    ) {}
}</code></pre>
                                    <div class="flex items-center justify-between border-t border-white/10 px-5 py-3 font-mono text-[11px] text-slate-400">
                                        <span>main</span>
                                        <span>Laravel · PHP</span>
                                    </div>
                                </div>

                                <div class="absolute -bottom-5 -left-5 hidden items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-lg sm:flex">
                                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-accent-50 text-accent-600">
                                        <x-ui.icon name="code" :size="20" />
                                    </span>
                                    <span class="text-sm">
                                        <strong class="block font-semibold text-slate-900">Código mantenible</strong>
                                        <span class="text-slate-500">Estructura antes que atajos</span>
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                </section>
                @break

            @case('profile')
                @if ($profile)
                    @php
                        $skills = $profile->skills->where('is_visible', true)->take(10);
                    @endphp

                    <section class="border-b border-slate-200 {{ $surfaceClass }}" aria-labelledby="resumen-perfil">
                        <div class="mx-auto grid w-full max-w-7xl gap-10 px-5 py-20 sm:px-8 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] lg:items-start" data-reveal>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-accent-700">Perfil</p>
                                <h2 id="resumen-perfil" class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                                    {{ $section->title ?: 'Perfil profesional' }}
                                </h2>
                                @if ($section->subtitle)
                                    <p class="mt-4 text-base leading-relaxed text-slate-600">{{ $section->subtitle }}</p>
                                @endif
                            </div>

                            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                                <div class="flex flex-wrap items-center gap-5">
                                    @if ($photo)
                                        <img
                                            src="{{ $photo->url(320) }}"
                                            alt="{{ $photo->alt ?: $profile->full_name }}"
                                            width="96"
                                            height="96"
                                            class="h-24 w-24 rounded-2xl object-cover"
                                            loading="lazy"
                                        >
                                    @else
                                        <span class="grid h-24 w-24 place-items-center rounded-2xl bg-slate-900 text-2xl font-semibold text-white" aria-hidden="true">
                                            {{ mb_substr($profile->full_name, 0, 1) }}
                                        </span>
                                    @endif

                                    <div class="min-w-0">
                                        <p class="text-lg font-semibold text-slate-900">{{ $profile->full_name }}</p>
                                        @if ($profile->headline)
                                            <p class="mt-1 text-sm text-slate-600">{{ $profile->headline }}</p>
                                        @endif
                                        @if ($profile->location)
                                            <p class="mt-1 flex items-center gap-1.5 text-sm text-slate-500">
                                                <x-ui.icon name="map-pin" :size="14" />
                                                {{ $profile->location }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                @if ($profile->bio)
                                    <p class="mt-6 text-base leading-relaxed text-slate-600">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($profile->bio), 320) }}
                                    </p>
                                @endif

                                @if ($skills->isNotEmpty())
                                    <ul class="mt-6 flex flex-wrap gap-2" aria-label="Tecnologías y habilidades">
                                        @foreach ($skills as $skill)
                                            <li class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700">
                                                {{ $skill->name }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                <div class="mt-8 flex flex-wrap items-center gap-3">
                                    <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 rounded-full bg-accent-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-accent-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600">
                                        Ver perfil completo
                                        <x-ui.icon name="arrow-right" :size="16" />
                                    </a>
                                    @if ($profile->cv)
                                        <a href="{{ $profile->cv->downloadUrl() }}" class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                                            <x-ui.icon name="download" :size="16" />
                                            Descargar CV
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </section>
                @endif
                @break

            @case('benefits')
                @php
                    $benefits = $site['blocks']['benefits'] ?? collect();
                @endphp

                @if ($benefits->isNotEmpty())
                    <section class="border-b border-slate-200 {{ $surfaceClass }}" aria-labelledby="beneficios-title">
                        <div class="mx-auto w-full max-w-7xl px-5 py-20 sm:px-8" data-reveal>
                            <div class="max-w-2xl">
                                <p class="text-xs font-semibold uppercase tracking-wider text-accent-700">Ventajas</p>
                                <h2 id="beneficios-title" class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                                    {{ $section->title ?: 'Por qué trabajar conmigo' }}
                                </h2>
                                @if ($section->subtitle)
                                    <p class="mt-4 text-base leading-relaxed text-slate-600">{{ $section->subtitle }}</p>
                                @endif
                            </div>

                            <ul class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($benefits as $benefit)
                                    @php
                                        $icon = $benefit->iconName();
                                    @endphp
                                    <li class="group relative overflow-hidden rounded-2xl border border-accent-100 bg-gradient-to-br from-accent-50 via-white to-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-accent-200 hover:shadow-lg">
                                        <div class="pointer-events-none absolute -right-8 -top-8 h-28 w-28 rounded-full bg-accent-100/70 blur-2xl" aria-hidden="true"></div>
                                        <span data-icon="{{ $icon }}" class="relative grid h-12 w-12 place-items-center rounded-xl bg-accent-600 text-white shadow-md ring-4 ring-accent-100/70">
                                            <x-ui.icon :name="$icon" :size="22" />
                                        </span>
                                        <h3 class="relative mt-5 text-base font-semibold text-slate-900">{{ $benefit->title }}</h3>
                                        @if ($benefit->description)
                                            <p class="relative mt-2 text-sm leading-relaxed text-slate-600">{{ $benefit->description }}</p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </section>
                @endif
                @break

            @case('process')
                @php
                    $steps = $site['blocks']['process'] ?? collect();
                @endphp

                @if ($steps->isNotEmpty())
                    <section class="border-b border-slate-200 {{ $surfaceClass }}" aria-labelledby="proceso-title">
                        <div class="mx-auto w-full max-w-7xl px-5 py-20 sm:px-8" data-reveal>
                            <div class="max-w-2xl">
                                <p class="text-xs font-semibold uppercase tracking-wider text-accent-700">Proceso</p>
                                <h2 id="proceso-title" class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                                    {{ $section->title ?: 'Cómo trabajamos' }}
                                </h2>
                                @if ($section->subtitle)
                                    <p class="mt-4 text-base leading-relaxed text-slate-600">{{ $section->subtitle }}</p>
                                @endif
                            </div>

                            <ol class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($steps as $index => $step)
                                    <li class="rounded-2xl border border-slate-200 bg-white p-6">
                                        <span class="font-mono text-xs font-semibold uppercase tracking-wider text-accent-700">
                                            Etapa {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <h3 class="mt-3 text-base font-semibold text-slate-900">{{ $step->title }}</h3>
                                        @if ($step->description)
                                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $step->description }}</p>
                                        @endif
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    </section>
                @endif
                @break

            @case('faq')
                @php
                    $faqs = $site['blocks']['faq'] ?? collect();
                @endphp

                @if ($faqs->isNotEmpty())
                    <section class="border-b border-slate-200 {{ $surfaceClass }}" aria-labelledby="preguntas-title">
                        <div class="mx-auto w-full max-w-4xl px-5 py-20 sm:px-8" data-reveal>
                            <div class="max-w-2xl">
                                <p class="text-xs font-semibold uppercase tracking-wider text-accent-700">Dudas</p>
                                <h2 id="preguntas-title" class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                                    {{ $section->title ?: 'Preguntas frecuentes' }}
                                </h2>
                                @if ($section->subtitle)
                                    <p class="mt-4 text-base leading-relaxed text-slate-600">{{ $section->subtitle }}</p>
                                @endif
                            </div>

                            <div class="mt-10 divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-white">
                                @foreach ($faqs as $faq)
                                    <details class="group px-6 py-4">
                                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-lg text-base font-semibold text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600">
                                            {{ $faq->title }}
                                            <x-ui.icon name="chevron-down" :size="18" class="shrink-0 text-slate-400 transition group-open:rotate-180" />
                                        </summary>
                                        @if ($faq->description)
                                            <p class="mt-3 pr-8 text-sm leading-relaxed text-slate-600">
                                                {{ $faq->description }}
                                            </p>
                                        @endif
                                    </details>
                                @endforeach
                            </div>
                        </div>
                    </section>
                @endif
                @break

            @case('blog')
                @php
                    $posts = $latestPosts ?? collect();
                @endphp

                @if ($posts->isNotEmpty())
                    <section class="border-b border-slate-200 {{ $surfaceClass }}" aria-labelledby="blog-inicio-title">
                        <div class="mx-auto w-full max-w-7xl px-5 py-20 sm:px-8" data-reveal>
                            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                                <div class="max-w-2xl">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-accent-700">Blog</p>
                                    <h2 id="blog-inicio-title" class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                                        {{ $section->title ?: 'Artículos' }}
                                    </h2>
                                    @if ($section->subtitle)
                                        <p class="mt-4 text-base leading-relaxed text-slate-600">{{ $section->subtitle }}</p>
                                    @endif
                                </div>
                                <a href="{{ route('blog.index') }}" class="inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-accent-700 transition hover:text-accent-600">
                                    Ver todos los artículos
                                    <x-ui.icon name="arrow-right" :size="16" />
                                </a>
                            </div>

                            <ul class="mt-10 grid gap-6 md:grid-cols-3">
                                @foreach ($posts as $post)
                                    <li class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                                        <a href="{{ $post->url() }}" class="block overflow-hidden bg-slate-100" aria-label="Leer {{ $post->title }}">
                                            @if ($post->cover)
                                                <img
                                                    src="{{ $post->cover->url(640) }}"
                                                    alt=""
                                                    width="{{ $post->cover->width }}"
                                                    height="{{ $post->cover->height }}"
                                                    loading="lazy"
                                                    decoding="async"
                                                    class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-[1.02]"
                                                >
                                            @else
                                                <div class="grid aspect-[16/10] w-full place-items-center bg-gradient-to-br from-accent-50 to-white text-accent-700">
                                                    <x-ui.icon name="layers" :size="34" />
                                                </div>
                                            @endif
                                        </a>

                                        <div class="flex flex-1 flex-col p-5">
                                            @if ($post->category)
                                                <p class="text-[11px] font-semibold uppercase tracking-wider text-accent-700">{{ $post->category->name }}</p>
                                            @endif
                                            <h3 class="mt-2 text-base font-semibold leading-snug text-slate-900">
                                                <a href="{{ $post->url() }}" class="transition hover:text-accent-700">{{ $post->title }}</a>
                                            </h3>
                                            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600">{{ $post->excerpt }}</p>
                                            <div class="mt-auto flex flex-wrap items-center gap-x-3 gap-y-1 pt-4 text-xs text-slate-500">
                                                @if ($post->published_at)
                                                    <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('d M Y') }}</time>
                                                @endif
                                                <span class="inline-flex items-center gap-1">
                                                    <x-ui.icon name="clock" :size="13" />
                                                    {{ $post->readingTime() }} min
                                                </span>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </section>
                @endif
                @break

            @case('services')
                @php
                    $services = $featuredServices ?? collect();
                @endphp

                @if ($services->isNotEmpty())
                    <section class="border-b border-slate-200 {{ $surfaceClass }}" aria-labelledby="servicios-inicio-title">
                        <div class="mx-auto w-full max-w-7xl px-5 py-20 sm:px-8" data-reveal>
                            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                                <div class="max-w-2xl">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-accent-700">Servicios</p>
                                    <h2 id="servicios-inicio-title" class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                                        {{ $section->title ?: 'Servicios' }}
                                    </h2>
                                    @if ($section->subtitle)
                                        <p class="mt-4 text-base leading-relaxed text-slate-600">{{ $section->subtitle }}</p>
                                    @endif
                                </div>
                                <a href="{{ route('services.index') }}" class="inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-accent-700 transition hover:text-accent-600">
                                    Ver todos los servicios
                                    <x-ui.icon name="arrow-right" :size="16" />
                                </a>
                            </div>

                            <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($services as $service)
                                    @php
                                        $benefits = $service->benefitList();
                                        $isSolid = $loop->index % 2 === 0;
                                    @endphp
                                    <li @class([
                                        'group flex h-full flex-col overflow-hidden rounded-2xl border shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg',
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
                                                ])>{{ $service->category->name }}</p>
                                            @endif
                                            <h3 @class([
                                                'mt-2 text-base font-semibold',
                                                'text-white' => $isSolid,
                                                'text-slate-900' => ! $isSolid,
                                            ])>
                                                <a href="{{ $service->url() }}" @class([
                                                    'transition',
                                                    'hover:text-accent-100' => $isSolid,
                                                    'hover:text-accent-700' => ! $isSolid,
                                                ])>{{ $service->title }}</a>
                                            </h3>
                                            <p @class([
                                                'mt-2 line-clamp-3 text-sm leading-relaxed',
                                                'text-white/90' => $isSolid,
                                                'text-slate-600' => ! $isSolid,
                                            ])>{{ $service->summary }}</p>

                                            @if ($benefits !== [])
                                                <ul class="mt-4 space-y-1.5">
                                                    @foreach (array_slice($benefits, 0, 2) as $benefit)
                                                        <li @class([
                                                            'flex items-start gap-2 text-xs',
                                                            'text-white/90' => $isSolid,
                                                            'text-slate-600' => ! $isSolid,
                                                        ])>
                                                            <x-ui.icon name="check" :size="13" class="mt-0.5 shrink-0 {{ $isSolid ? 'text-accent-100' : 'text-accent-600' }}" />
                                                            <span>{{ $benefit }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif

                                            <a href="{{ $service->url() }}" class="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-semibold transition {{ $isSolid ? 'text-white hover:text-accent-100' : 'text-accent-700 hover:text-accent-600' }}">
                                                Ver servicio
                                                <x-ui.icon name="arrow-right" :size="15" />
                                            </a>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </section>
                @endif
                @break

            @case('projects')
                @php
                    $projects = $homeProjects ?? collect();
                @endphp

                @if ($projects->isNotEmpty())
                    <section class="border-b border-slate-200 {{ $surfaceClass }}" aria-labelledby="proyectos-inicio-title">
                        <div class="mx-auto w-full max-w-7xl px-5 py-20 sm:px-8" data-reveal>
                            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                                <div class="max-w-2xl">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-accent-700">Portafolio</p>
                                    <h2 id="proyectos-inicio-title" class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                                        {{ $section->title ?: 'Proyectos' }}
                                    </h2>
                                    @if ($section->subtitle)
                                        <p class="mt-4 text-base leading-relaxed text-slate-600">{{ $section->subtitle }}</p>
                                    @endif
                                </div>
                                <a href="{{ route('projects.index') }}" class="inline-flex shrink-0 items-center gap-2 text-sm font-semibold text-accent-700 transition hover:text-accent-600">
                                    Ver todos los proyectos
                                    <x-ui.icon name="arrow-right" :size="16" />
                                </a>
                            </div>

                            <div
                                class="relative mt-10"
                                x-data="{
                                    autoplay: true,
                                    timer: null,
                                    init() {
                                        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                                            this.autoplay = false;
                                            return;
                                        }
                                        this.play();
                                        document.addEventListener('visibilitychange', () => {
                                            document.hidden ? this.pause() : this.resume();
                                        });
                                    },
                                    destroy() {
                                        this.pause();
                                    },
                                    play() {
                                        this.pause();
                                        this.timer = setInterval(() => this.advance(), 5000);
                                    },
                                    pause() {
                                        if (this.timer) {
                                            clearInterval(this.timer);
                                            this.timer = null;
                                        }
                                    },
                                    resume() {
                                        if (this.autoplay && !this.timer) {
                                            this.play();
                                        }
                                    },
                                    toggle() {
                                        this.autoplay = !this.autoplay;
                                        this.autoplay ? this.resume() : this.pause();
                                    },
                                    advance() {
                                        const track = this.$refs.track || document.querySelector('[data-project-track]');
                                        const card = track?.querySelector('[data-project-card]');
                                        const max = track ? track.scrollWidth - track.clientWidth : 0;
                                        if (!track || max <= 0) {
                                            return;
                                        }
                                        const step = card ? card.getBoundingClientRect().width + 24 : track.clientWidth * 0.85;
                                        if (track.scrollLeft >= max - 8) {
                                            track.scrollTo({ left: 0, behavior: 'smooth' });
                                        } else {
                                            track.scrollBy({ left: step, behavior: 'smooth' });
                                        }
                                    },
                                    move(direction) {
                                        const track = this.$refs.track || document.querySelector('[data-project-track]');
                                        const card = track?.querySelector('[data-project-card]');
                                        if (!track) {
                                            return;
                                        }
                                        const step = card ? card.getBoundingClientRect().width + 24 : track.clientWidth * 0.85;
                                        track.scrollBy({ left: direction * step, behavior: 'smooth' });
                                    }
                                }"
                                @mouseenter="pause()"
                                @mouseleave="resume()"
                                @focusin="pause()"
                                @focusout="resume()"
                            >
                                @if ($projects->count() > 1)
                                    <div class="mb-4 flex justify-end gap-2">
                                        <button
                                            type="button"
                                            @click="move(-1)"
                                            aria-label="Ver proyectos anteriores"
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-700 shadow-sm transition hover:border-accent-600 hover:text-accent-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600"
                                        >
                                            <x-ui.icon name="arrow-left" :size="18" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="move(1)"
                                            aria-label="Ver proyectos siguientes"
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-700 shadow-sm transition hover:border-accent-600 hover:text-accent-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600"
                                        >
                                            <x-ui.icon name="arrow-right" :size="18" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="toggle()"
                                            :aria-label="autoplay ? 'Pausar el desplazamiento automático' : 'Reanudar el desplazamiento automático'"
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-700 shadow-sm transition hover:border-accent-600 hover:text-accent-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600"
                                        >
                                            <x-ui.icon name="pause" x-show="autoplay" :size="18" />
                                            <x-ui.icon name="play" x-show="!autoplay" :size="18" />
                                        </button>
                                    </div>
                                @endif

                                <ul
                                    x-ref="track"
                                    data-project-track
                                    tabindex="0"
                                    aria-label="Carrusel de proyectos"
                                    class="flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth pb-4 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent-600 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                                >
                                    @foreach ($projects as $project)
                                        <li data-project-card class="group w-[82vw] max-w-sm shrink-0 snap-start overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-slate-300 hover:shadow-lg sm:w-[360px] lg:w-[380px]">
                                            <a href="{{ $project->url() }}" class="block overflow-hidden bg-slate-100" aria-label="Ver el proyecto {{ $project->title }}">
                                                @if ($project->image)
                                                    <img
                                                        src="{{ $project->image->url(640) }}"
                                                        alt=""
                                                        width="{{ $project->image->width }}"
                                                        height="{{ $project->image->height }}"
                                                        loading="lazy"
                                                        decoding="async"
                                                        class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105"
                                                    >
                                                @else
                                                    <div class="grid aspect-[16/10] place-items-center text-slate-400">
                                                        <x-ui.icon name="globe" :size="30" />
                                                    </div>
                                                @endif
                                            </a>
                                            <div class="p-5">
                                                @if ($project->category)
                                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-accent-700">{{ $project->category->name }}</p>
                                                @endif
                                                <h3 class="mt-2 text-base font-semibold text-slate-900">
                                                    <a href="{{ $project->url() }}" class="transition hover:text-accent-700">{{ $project->title }}</a>
                                                </h3>
                                                <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600">{{ $project->summary }}</p>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </section>
                @endif
                @break

            @case('contact')
                <section class="bg-slate-900" aria-labelledby="cta-title">
                    <div class="mx-auto flex w-full max-w-7xl flex-col items-start justify-between gap-8 px-5 py-16 sm:px-8 lg:flex-row lg:items-center" data-reveal>
                        <div>
                            <h2 id="cta-title" class="max-w-2xl text-3xl font-semibold tracking-tight text-white sm:text-4xl">
                                {{ $site['cta_title'] }}
                            </h2>
                            <p class="mt-3 max-w-xl text-base leading-relaxed text-slate-300">
                                {{ $site['cta_text'] }}
                            </p>
                        </div>
                        @if (filled($site['cta_label']))
                            <a href="{{ $ctaUrl }}" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                {{ $site['cta_label'] }}
                                <x-ui.icon name="arrow-up-right" :size="17" />
                            </a>
                        @endif
                    </div>
                </section>
                @break
        @endswitch
    @endforeach
@endsection
