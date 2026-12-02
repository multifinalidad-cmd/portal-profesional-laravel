@extends('layouts.app')

@section('title', 'Página no encontrada — '.$site['brand'])
@section('description', 'La página que buscas no existe o ha cambiado de ubicación.')

@section('content')
    <section class="bg-white" aria-labelledby="error-title">
        <div class="mx-auto flex w-full max-w-3xl flex-col items-center px-5 py-24 text-center sm:px-8 lg:py-32">
            <p class="font-mono text-sm font-semibold tracking-widest text-blue-600" aria-hidden="true">404</p>

            <h1 id="error-title" class="mt-4 text-4xl font-semibold tracking-tight text-slate-900 sm:text-5xl">
                Página no encontrada
            </h1>

            <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-600">
                La dirección que has introducido no existe o ha cambiado de ubicación. Puedes volver al inicio o escribirme si necesitas ayuda.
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
