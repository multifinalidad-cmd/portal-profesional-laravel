@extends('layouts.app')

@section('title', 'Estudios')
@section('description', 'Formación académica, cursos y certificaciones verificadas del perfil profesional.')
@section('robots', 'noindex, follow')

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200 bg-white" aria-labelledby="estudios-title">
        <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
            <div class="absolute -right-40 -top-40 h-96 w-96 rounded-full bg-accent-50 blur-3xl"></div>
        </div>

        <div class="mx-auto w-full max-w-5xl px-5 py-14 sm:px-8 lg:py-20">
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500" aria-label="Ruta de navegación">
                <a href="{{ route('profile') }}" class="transition hover:text-slate-900">Perfil</a>
                <span aria-hidden="true">/</span>
                <span class="text-slate-900" aria-current="page">Estudios</span>
            </nav>

            <h1 id="estudios-title" class="mt-6 text-4xl font-semibold tracking-tight text-slate-900 sm:text-5xl">
                Estudios y certificaciones
            </h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600">
                Formación académica, cursos y certificaciones que respaldan el trabajo de
                {{ $profile->full_name }}. La página principal del perfil muestra solo los estudios
                directamente relacionados con los servicios ofrecidos.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                    <x-ui.icon name="arrow-left" :size="16" />
                    Volver al perfil
                </a>
                <a href="{{ route('quote') }}" class="inline-flex items-center gap-2 rounded-full bg-accent-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-700">
                    Cotizar un proyecto
                    <x-ui.icon name="arrow-up-right" :size="16" />
                </a>
            </div>
        </div>
    </section>

    <div class="mx-auto w-full max-w-5xl space-y-14 px-5 py-16 sm:px-8 lg:py-20">
        @if ($profile->education->isEmpty() && $profile->certifications->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-50 text-slate-400 ring-1 ring-slate-200">
                    <x-ui.icon name="graduation" :size="22" />
                </span>
                <h2 class="mt-5 text-lg font-semibold text-slate-900">Todavía no hay estudios publicados</h2>
                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-600">
                    La formación y las certificaciones aparecerán aquí cuando se registren y se marquen
                    como visibles en el panel de administración.
                </p>
                <a href="{{ route('profile') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-accent-700 transition hover:text-accent-600">
                    Volver al perfil
                    <x-ui.icon name="arrow-right" :size="15" />
                </a>
            </div>
        @else
            @if ($profile->education->isNotEmpty())
                <section aria-labelledby="estudios-formacion-title">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-accent-50 text-accent-700">
                            <x-ui.icon name="graduation" :size="20" />
                        </span>
                        <h2 id="estudios-formacion-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                            Formación académica
                        </h2>
                    </div>

                    <div class="mt-8 grid gap-4 sm:grid-cols-2">
                        @foreach ($profile->education as $study)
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

            @if ($profile->certifications->isNotEmpty())
                <section aria-labelledby="estudios-certificaciones-title">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-accent-50 text-accent-700">
                            <x-ui.icon name="check" :size="20" />
                        </span>
                        <h2 id="estudios-certificaciones-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                            Cursos y certificaciones
                        </h2>
                    </div>

                    <ul class="mt-8 grid gap-3 sm:grid-cols-2">
                        @foreach ($profile->certifications as $certification)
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

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                <p class="text-sm leading-relaxed text-slate-600">
                    ¿Quieres conocer cómo esta formación se aplica a tu proyecto?
                    <a href="{{ route('quote') }}" class="font-semibold text-accent-700 transition hover:text-accent-600">Cuéntame qué necesitas</a>.
                </p>
            </div>
        @endif
    </div>
@endsection
