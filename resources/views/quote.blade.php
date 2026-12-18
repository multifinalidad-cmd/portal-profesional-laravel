@extends('layouts.app')

@section('title', $site['quote_title'])
@section('description', \Illuminate\Support\Str::limit(strip_tags((string) $site['quote_intro']), 155))

@push('structured_data')
    @php
        $quoteUrl = route('quote');
        $quoteDescription = \Illuminate\Support\Str::limit(strip_tags((string) $site['quote_intro']), 155);

        $structuredData = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'ContactPage',
                    '@id' => $quoteUrl.'#page',
                    'url' => $quoteUrl,
                    'name' => $site['quote_title'],
                    'description' => $quoteDescription,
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
                            'name' => 'Cotizar',
                            'item' => $quoteUrl,
                        ],
                    ],
                ],
            ],
        ];
    @endphp

    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endpush

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200 bg-white" aria-labelledby="cotizador-title">
        <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
            <div class="absolute inset-0 bg-[linear-gradient(to_bottom,#ffffff,transparent_70%)]"></div>
            <div class="absolute -right-32 -top-24 h-80 w-80 rounded-full bg-accent-50 blur-3xl"></div>
        </div>

        <div class="mx-auto w-full max-w-7xl px-5 py-16 sm:px-8 lg:py-20">
            <p class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-slate-600">
                <span class="h-1.5 w-1.5 rounded-full bg-accent-600" aria-hidden="true"></span>
                Cotización
            </p>

            <h1 id="cotizador-title" class="mt-5 max-w-3xl text-4xl font-semibold leading-[1.1] tracking-tight text-slate-900 sm:text-5xl">
                {{ $site['quote_title'] }}
            </h1>

            <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                {{ $site['quote_intro'] }}
            </p>
        </div>
    </section>

    <section id="formulario" class="border-b border-slate-200 bg-slate-50" aria-labelledby="formulario-title">
        <div class="mx-auto grid w-full max-w-7xl gap-10 px-5 py-16 sm:px-8 lg:grid-cols-[minmax(0,1fr)_340px] lg:items-start">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <h2 id="formulario-title" class="text-2xl font-semibold tracking-tight text-slate-900">
                    Cuéntame sobre tu proyecto
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Los campos marcados con <span class="font-semibold text-slate-900">*</span> son obligatorios.
                </p>

                @if (session('status'))
                    <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-4 text-sm leading-relaxed text-emerald-900" role="status" tabindex="-1">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-4 text-sm text-red-900" role="alert">
                        <p class="font-semibold">Revisa los campos marcados antes de enviar.</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('quote.store') }}" method="POST" class="mt-8">
                    @csrf

                    <div class="absolute -left-[9999px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
                        <label for="website">No completar este campo</label>
                        <input type="text" id="website" name="website" value="" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-900">Nombre <span aria-hidden="true">*</span></label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                autocomplete="name"
                                required
                                @class([
                                    'mt-1.5 block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2',
                                    'border-red-400 focus:border-red-500 focus:ring-red-200' => $errors->has('name'),
                                    'border-slate-300 focus:border-accent-600 focus:ring-accent-100' => ! $errors->has('name'),
                                ])
                                @if ($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif
                            >
                            @error('name')
                                <p id="name-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-900">Correo electrónico <span aria-hidden="true">*</span></label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                autocomplete="email"
                                inputmode="email"
                                required
                                @class([
                                    'mt-1.5 block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2',
                                    'border-red-400 focus:border-red-500 focus:ring-red-200' => $errors->has('email'),
                                    'border-slate-300 focus:border-accent-600 focus:ring-accent-100' => ! $errors->has('email'),
                                ])
                                @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                            >
                            @error('email')
                                <p id="email-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-semibold text-slate-900">Teléfono o WhatsApp <span class="font-normal text-slate-500">(opcional)</span></label>
                            <input
                                id="phone"
                                name="phone"
                                type="tel"
                                value="{{ old('phone') }}"
                                autocomplete="tel"
                                inputmode="tel"
                                @class([
                                    'mt-1.5 block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2',
                                    'border-red-400 focus:border-red-500 focus:ring-red-200' => $errors->has('phone'),
                                    'border-slate-300 focus:border-accent-600 focus:ring-accent-100' => ! $errors->has('phone'),
                                ])
                                @if ($errors->has('phone')) aria-invalid="true" aria-describedby="phone-error" @endif
                            >
                            @error('phone')
                                <p id="phone-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="company" class="block text-sm font-semibold text-slate-900">Empresa o marca <span class="font-normal text-slate-500">(opcional)</span></label>
                            <input
                                id="company"
                                name="company"
                                type="text"
                                value="{{ old('company') }}"
                                autocomplete="organization"
                                @class([
                                    'mt-1.5 block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2',
                                    'border-red-400 focus:border-red-500 focus:ring-red-200' => $errors->has('company'),
                                    'border-slate-300 focus:border-accent-600 focus:ring-accent-100' => ! $errors->has('company'),
                                ])
                                @if ($errors->has('company')) aria-invalid="true" aria-describedby="company-error" @endif
                            >
                            @error('company')
                                <p id="company-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="project_type" class="block text-sm font-semibold text-slate-900">Tipo de proyecto <span aria-hidden="true">*</span></label>
                            <select
                                id="project_type"
                                name="project_type"
                                required
                                @class([
                                    'mt-1.5 block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition focus:outline-none focus:ring-2',
                                    'border-red-400 focus:border-red-500 focus:ring-red-200' => $errors->has('project_type'),
                                    'border-slate-300 focus:border-accent-600 focus:ring-accent-100' => ! $errors->has('project_type'),
                                ])
                                @if ($errors->has('project_type')) aria-invalid="true" aria-describedby="project-type-error" @endif
                            >
                                <option value="">Selecciona una opción</option>
                                @foreach (\App\Enums\ProjectType::options() as $value => $label)
                                    <option value="{{ $value }}" @selected(old('project_type') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('project_type')
                                <p id="project-type-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="budget" class="block text-sm font-semibold text-slate-900">Presupuesto estimado <span class="font-normal text-slate-500">(opcional)</span></label>
                            <input
                                id="budget"
                                name="budget"
                                type="text"
                                value="{{ old('budget') }}"
                                placeholder="Ej.: 5.000.000 COP o por definir"
                                @class([
                                    'mt-1.5 block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2',
                                    'border-red-400 focus:border-red-500 focus:ring-red-200' => $errors->has('budget'),
                                    'border-slate-300 focus:border-accent-600 focus:ring-accent-100' => ! $errors->has('budget'),
                                ])
                                @if ($errors->has('budget')) aria-invalid="true" aria-describedby="budget-error" @endif
                            >
                            @error('budget')
                                <p id="budget-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="message" class="block text-sm font-semibold text-slate-900">¿Qué necesitas? <span aria-hidden="true">*</span></label>
                            <textarea
                                id="message"
                                name="message"
                                rows="6"
                                required
                                placeholder="Objetivo del sitio, secciones que imaginas, si ya tienes dominio o textos, y el plazo aproximado."
                                @class([
                                    'mt-1.5 block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2',
                                    'border-red-400 focus:border-red-500 focus:ring-red-200' => $errors->has('message'),
                                    'border-slate-300 focus:border-accent-600 focus:ring-accent-100' => ! $errors->has('message'),
                                ])
                                @if ($errors->has('message')) aria-invalid="true" aria-describedby="message-error" @endif
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p id="message-error" class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4">
                        <label for="privacy" class="flex items-start gap-3 text-sm leading-relaxed text-slate-700">
                            <input
                                id="privacy"
                                name="privacy"
                                type="checkbox"
                                value="1"
                                required
                                @checked(old('privacy'))
                                class="mt-0.5 h-4 w-4 shrink-0 rounded border-slate-300 text-accent-600 focus:ring-2 focus:ring-accent-600"
                                @if ($errors->has('privacy')) aria-invalid="true" aria-describedby="privacy-error" @endif
                            >
                            <span>
                                Acepto el tratamiento de mis datos para recibir respuesta a esta solicitud. No se usarán para otros fines.
                                @php
                                    $privacyPage = collect($site['legal_pages'])->firstWhere('slug', 'politica-de-privacidad');
                                @endphp
                                @if ($privacyPage)
                                    <a href="{{ $privacyPage['url'] }}" class="font-medium text-accent-700 underline underline-offset-2 hover:text-accent-600">
                                        Leer la política de privacidad
                                    </a>.
                                @endif
                            </span>
                        </label>
                        @error('privacy')
                            <p id="privacy-error" class="mt-2 text-xs font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-accent-600 px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600 sm:w-auto">
                        Enviar solicitud
                        <x-ui.icon name="arrow-right" :size="17" />
                    </button>
                </form>
            </div>

            <aside class="space-y-6" aria-label="Información de contacto y proceso">
                @if ($site['email'] || $site['phone'] || $site['whatsapp_url'])
                    <div class="rounded-3xl border border-slate-200 bg-white p-6">
                        <h2 class="text-base font-semibold text-slate-900">Contacto directo</h2>
                        <ul class="mt-4 space-y-3 text-sm">
                            @if ($site['email'])
                                <li>
                                    <a href="mailto:{{ $site['email'] }}" class="inline-flex items-center gap-2 text-slate-600 transition hover:text-slate-900">
                                        <x-ui.icon name="mail" :size="16" />
                                        {{ $site['email'] }}
                                    </a>
                                </li>
                            @endif
                            @if ($site['phone'] && $site['phone_href'])
                                <li>
                                    <a href="{{ $site['phone_href'] }}" class="inline-flex items-center gap-2 text-slate-600 transition hover:text-slate-900">
                                        <x-ui.icon name="phone" :size="16" />
                                        {{ $site['phone'] }}
                                    </a>
                                </li>
                            @endif
                            @if ($site['whatsapp_url'])
                                <li>
                                    <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-slate-600 transition hover:text-slate-900">
                                        <x-ui.icon name="whatsapp" :size="16" />
                                        WhatsApp
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif

                <div class="rounded-3xl border border-slate-200 bg-white p-6">
                    <h2 class="text-base font-semibold text-slate-900">Qué pasa después</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $site['quote_note'] }}</p>
                    <ol class="mt-5 space-y-3 text-sm text-slate-600">
                        <li class="flex gap-3">
                            <span class="font-mono text-xs font-semibold text-accent-700">01</span>
                            <span>Recibo tu solicitud con los datos del formulario.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="font-mono text-xs font-semibold text-accent-700">02</span>
                            <span>Reviso el alcance y los contenidos disponibles.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="font-mono text-xs font-semibold text-accent-700">03</span>
                            <span>Te escribo con preguntas o un siguiente paso concreto.</span>
                        </li>
                    </ol>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6">
                    <h2 class="text-base font-semibold text-slate-900">Mientras tanto</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">
                        Puedes revisar la trayectoria y las tecnologías con las que trabajo antes de enviar la solicitud.
                    </p>
                    <a href="{{ route('profile') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-accent-700 transition hover:text-accent-600">
                        Conocer el perfil
                        <x-ui.icon name="arrow-up-right" :size="16" />
                    </a>
                </div>
            </aside>
        </div>
    </section>
@endsection
