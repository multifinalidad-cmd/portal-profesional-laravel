@extends('layouts.app')

@section('title', $title.' — '.$site['brand'])
@section('description', $description)

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200 bg-slate-50">
        <div class="mx-auto w-full max-w-4xl px-5 py-20 text-center sm:px-8 lg:py-28">
            <p class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-slate-600">
                <span class="h-1.5 w-1.5 rounded-full bg-blue-600" aria-hidden="true"></span>
                Sección en preparación
            </p>

            <h1 class="mt-6 text-4xl font-semibold tracking-tight text-slate-900 sm:text-5xl">
                {{ $title }}
            </h1>

            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                {{ $description }}
            </p>

            <p class="mx-auto mt-6 max-w-xl text-sm leading-relaxed text-slate-500">
                Esta sección forma parte de la etapa <strong class="font-semibold text-slate-700">{{ $stage }}</strong> del desarrollo. Se habilitará con contenido administrado desde el CMS; no se publica información de ejemplo como si fuera real.
            </p>

            <div class="mt-9 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                    Volver al inicio
                    <x-ui.icon name="arrow-left" :size="17" />
                </a>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                    Contacto
                    <x-ui.icon name="arrow-up-right" :size="17" />
                </a>
            </div>
        </div>
    </section>
@endsection
