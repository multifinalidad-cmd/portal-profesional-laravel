@extends('layouts.app')

@php
    $isVisible = (bool) $profile;
    $photo = $profile?->photo;
@endphp

@section('title', $isVisible ? ($profile->full_name ?: 'Perfil profesional') : 'Perfil profesional')
@section('description', $isVisible && $profile->headline
    ? $profile->headline
    : 'Perfil profesional, formación, experiencia y habilidades.')

@if (! $isVisible)
    @section('robots', 'noindex, follow')
@endif

@if ($isVisible)
    @push('structured_data')
        @php
            $person = array_filter([
                '@type' => 'Person',
                '@id' => route('profile').'#person',
                'name' => $profile->full_name,
                'url' => route('profile'),
                'jobTitle' => $profile->headline,
                'description' => $profile->bio,
                'image' => $photo?->url(640),
                'address' => $profile->location,
                'sameAs' => array_values(array_map(fn (array $social): string => $social['url'], $site['socials'])),
                'knowsAbout' => $profile->skills->pluck('name')->values()->all(),
            ], fn ($value): bool => filled($value));

            $structuredData = [
                '@context' => 'https://schema.org',
                '@graph' => [
                    $person,
                    [
                        '@type' => 'ProfilePage',
                        'url' => route('profile'),
                        'name' => $profile->full_name ?: 'Perfil profesional',
                        'inLanguage' => 'es-CO',
                        'mainEntity' => ['@id' => route('profile').'#person'],
                    ],
                ],
            ];
        @endphp

        <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @endpush
@endif

@section('content')
    @if (! $isVisible)
        <section class="border-b border-slate-200 bg-slate-50" aria-labelledby="perfil-vacio">
            <div class="mx-auto w-full max-w-3xl px-5 py-24 text-center sm:px-8 lg:py-32">
                <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-white text-slate-400 ring-1 ring-slate-200">
                    <x-ui.icon name="briefcase" :size="26" />
                </span>
                <h1 id="perfil-vacio" class="mt-6 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                    Perfil en preparación
                </h1>
                <p class="mx-auto mt-4 max-w-xl text-base leading-relaxed text-slate-600">
                    La biografía, la trayectoria y las habilidades se publicarán desde el panel de administración cuando la información esté verificada. No se muestran datos de ejemplo.
                </p>
                <div class="mt-9 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full bg-accent-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600">
                        Volver al inicio
                        <x-ui.icon name="arrow-left" :size="17" />
                    </a>
                    <a href="{{ route('quote') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                        Hablar de un proyecto
                        <x-ui.icon name="arrow-up-right" :size="17" />
                    </a>
                </div>
            </div>
        </section>
    @else
        <section class="relative overflow-hidden border-b border-slate-200 bg-white" aria-labelledby="perfil-nombre">
            <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                <div class="absolute -right-40 -top-40 h-96 w-96 rounded-full bg-accent-50 blur-3xl"></div>
            </div>

            <div class="mx-auto grid w-full max-w-7xl gap-12 px-5 py-16 sm:px-8 lg:grid-cols-[minmax(0,0.7fr)_minmax(0,1.3fr)] lg:items-center lg:py-24">
                <div class="mx-auto w-full max-w-sm">
                    @if ($photo)
                        <img
                            src="{{ $photo->url(640) }}"
                            alt="{{ $photo->alt ?: $profile->full_name }}"
                            @if ($photo->width) width="{{ $photo->width }}" @endif
                            @if ($photo->height) height="{{ $photo->height }}" @endif
                            class="aspect-[4/5] w-full rounded-3xl border border-slate-200 object-cover shadow-xl shadow-slate-900/5"
                        >
                    @else
                        <div class="aspect-[4/5] w-full rounded-3xl border border-slate-200 bg-slate-900 p-8 text-white shadow-xl shadow-slate-900/5">
                            <span class="font-mono text-xs text-slate-400">perfil</span>
                            <p class="mt-4 text-3xl font-semibold leading-tight">{{ $profile->full_name }}</p>
                            @if ($profile->headline)
                                <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $profile->headline }}</p>
                            @endif
                        </div>
                    @endif
                </div>

                <div>
                    <p class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-slate-600">
                        <span class="h-1.5 w-1.5 rounded-full bg-accent-600" aria-hidden="true"></span>
                        Perfil profesional
                    </p>

                    <h1 id="perfil-nombre" class="mt-6 text-4xl font-semibold tracking-tight text-slate-900 sm:text-5xl">
                        {{ $profile->full_name }}
                    </h1>

                    @if ($profile->headline)
                        <p class="mt-4 text-lg font-medium text-slate-700">{{ $profile->headline }}</p>
                    @endif

                    <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-slate-500">
                        @if ($profile->location)
                            <span class="inline-flex items-center gap-1.5">
                                <x-ui.icon name="map-pin" :size="15" />
                                {{ $profile->location }}
                            </span>
                        @endif
                        @if ($profile->availability)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-accent-50 px-3 py-1 font-semibold text-accent-700">
                                <x-ui.icon name="spark" :size="14" />
                                {{ $profile->availability }}
                            </span>
                        @endif
                    </div>

                    @if ($profile->bio)
                        <div class="mt-7 max-w-2xl space-y-4 text-base leading-relaxed text-slate-600">
                            {!! nl2br(e($profile->bio)) !!}
                        </div>
                    @endif

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        @if ($profile->cv)
                            <a href="{{ $profile->cv->downloadUrl() }}" class="inline-flex items-center gap-2 rounded-full bg-accent-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600">
                                <x-ui.icon name="download" :size="16" />
                                Descargar CV
                            </a>
                        @endif
                        <a href="{{ route('quote') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                            Cotizar un proyecto
                            <x-ui.icon name="arrow-up-right" :size="16" />
                        </a>
                    </div>

                    @if ($site['socials'] !== [])
                        <ul class="mt-7 flex flex-wrap items-center gap-2" aria-label="Perfiles y redes">
                            @foreach ($site['socials'] as $social)
                                <li>
                                    <a
                                        href="{{ $social['url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-slate-300 hover:text-slate-900"
                                    >
                                        <x-ui.icon :name="$social['icon']" :size="14" />
                                        {{ $social['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </section>

        <div class="mx-auto w-full max-w-7xl px-5 py-16 sm:px-8 lg:py-20">
            <div class="grid gap-14 lg:grid-cols-[minmax(0,1.35fr)_minmax(0,0.65fr)] lg:items-start">
                <div class="space-y-14">
                    @if ($profile->experiences->isNotEmpty())
                        <section aria-labelledby="experiencia-title">
                            <div class="flex items-center gap-3">
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-accent-50 text-accent-700">
                                    <x-ui.icon name="briefcase" :size="20" />
                                </span>
                                <h2 id="experiencia-title" class="text-2xl font-semibold tracking-tight text-slate-900">Experiencia profesional</h2>
                            </div>

                            <ol class="mt-8 space-y-8 border-l border-slate-200 pl-6">
                                @foreach ($profile->experiences as $experience)
                                    <li class="relative">
                                        <span class="absolute -left-[1.85rem] top-1.5 h-3 w-3 rounded-full border-2 border-white bg-accent-600 ring-2 ring-accent-100" aria-hidden="true"></span>
                                        <div class="rounded-2xl border border-slate-200 bg-white p-6">
                                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                                <h3 class="text-lg font-semibold text-slate-900">{{ $experience->role }}</h3>
                                                <p class="font-mono text-xs text-slate-500">
                                                    {{ $experience->started_on?->translatedFormat('M Y') }} —
                                                    {{ $experience->is_current || ! $experience->ended_on ? 'Actualidad' : $experience->ended_on->translatedFormat('M Y') }}
                                                </p>
                                            </div>
                                            <p class="mt-1 text-sm font-medium text-slate-700">{{ $experience->organization }}</p>
                                            @if ($experience->location)
                                                <p class="mt-1 flex items-center gap-1.5 text-sm text-slate-500">
                                                    <x-ui.icon name="map-pin" :size="14" />
                                                    {{ $experience->location }}
                                                </p>
                                            @endif
                                            @if ($experience->description)
                                                <div class="mt-4 space-y-2 text-sm leading-relaxed text-slate-600">
                                                    {!! nl2br(e($experience->description)) !!}
                                                </div>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        </section>
                    @endif

                    @if ($education->isNotEmpty())
                        <section aria-labelledby="formacion-title">
                            <div class="flex items-center gap-3">
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-accent-50 text-accent-700">
                                    <x-ui.icon name="graduation" :size="20" />
                                </span>
                                <h2 id="formacion-title" class="text-2xl font-semibold tracking-tight text-slate-900">Formación</h2>
                            </div>

                            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                                @foreach ($education as $study)
                                    <article class="rounded-2xl border border-slate-200 bg-white p-6">
                                        <p class="font-mono text-xs text-slate-500">
                                            @if ($study->started_on && $study->ended_on)
                                                {{ $study->started_on->translatedFormat('Y') }} – {{ $study->ended_on->translatedFormat('Y') }}
                                            @elseif ($study->started_on)
                                                {{ $study->started_on->translatedFormat('Y') }} – Actualidad
                                            @elseif ($study->ended_on)
                                                {{ $study->ended_on->translatedFormat('Y') }}
                                            @else
                                                Formación
                                            @endif
                                        </p>
                                        <h3 class="mt-2 text-base font-semibold text-slate-900">{{ $study->program }}</h3>
                                        <p class="mt-1 text-sm text-slate-600">{{ $study->institution }}</p>
                                        @if ($study->description)
                                            <p class="mt-3 text-sm leading-relaxed text-slate-500">{{ $study->description }}</p>
                                        @endif
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    @if ($certifications->isNotEmpty())
                        <section aria-labelledby="certificaciones-title">
                            <div class="flex items-center gap-3">
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-accent-50 text-accent-700">
                                    <x-ui.icon name="check" :size="20" />
                                </span>
                                <h2 id="certificaciones-title" class="text-2xl font-semibold tracking-tight text-slate-900">Certificaciones</h2>
                            </div>

                            <ul class="mt-8 space-y-3">
                                @foreach ($certifications as $certification)
                                    <li class="rounded-2xl border border-slate-200 bg-white p-5">
                                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                                            <h3 class="text-base font-semibold text-slate-900">{{ $certification->name }}</h3>
                                            @if ($certification->issued_on)
                                                <span class="font-mono text-xs text-slate-500">{{ $certification->issued_on->translatedFormat('Y') }}</span>
                                            @endif
                                        </div>
                                        <p class="mt-1 text-sm text-slate-600">{{ $certification->issuer }}</p>
                                        @if ($certification->description)
                                            <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $certification->description }}</p>
                                        @endif
                                        @if ($certification->credential_url && \App\Models\MenuItem::isSafeExternalUrl($certification->credential_url))
                                            <a href="{{ $certification->credential_url }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-accent-700 hover:text-accent-600">
                                                Ver credencial
                                                <x-ui.icon name="external-link" :size="14" />
                                            </a>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    @if ($hiddenStudies > 0)
                        <a
                            href="{{ route('profile.studies') }}"
                            class="group flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-accent-200 hover:bg-accent-50/50 sm:flex-row sm:items-center sm:justify-between"
                        >
                            <div>
                                <p class="text-base font-semibold text-slate-900">Ver todos los estudios</p>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                    {{ $hiddenStudies }} {{ $hiddenStudies === 1 ? 'estudio adicional' : 'estudios adicionales' }} entre formación y certificaciones.
                                </p>
                            </div>
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-accent-50 text-accent-700 transition group-hover:bg-accent-100">
                                <x-ui.icon name="arrow-right" :size="18" />
                            </span>
                        </a>
                    @endif
                </div>

                <aside class="space-y-8">
                    @if ($profile->skills->isNotEmpty())
                        <section class="rounded-2xl border border-slate-200 bg-slate-50 p-6" aria-labelledby="habilidades-title">
                            <h2 id="habilidades-title" class="text-sm font-semibold uppercase tracking-wider text-slate-900">Habilidades</h2>

                            <div class="mt-5 space-y-5">
                                @foreach ($profile->skills->groupBy(fn ($skill) => $skill->category ?: 'General') as $category => $skills)
                                    <div>
                                        <h3 class="text-xs font-semibold text-slate-500">{{ $category }}</h3>
                                        <ul class="mt-2 flex flex-wrap gap-2">
                                            @foreach ($skills as $skill)
                                                <li class="rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                                                    {{ $skill->name }}
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <section class="rounded-2xl bg-slate-900 p-6 text-white" aria-labelledby="contacto-perfil">
                        <h2 id="contacto-perfil" class="text-lg font-semibold">¿Trabajamos juntos?</h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-300">
                            Cuéntame qué necesitas y revisamos el siguiente paso.
                        </p>
                        <a href="{{ route('quote') }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">
                            Cotizar un proyecto
                            <x-ui.icon name="arrow-up-right" :size="16" />
                        </a>
                    </section>
                </aside>
            </div>
        </div>
    @endif
@endsection
