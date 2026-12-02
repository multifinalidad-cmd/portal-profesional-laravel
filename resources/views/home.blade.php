@extends('layouts.app')

@section('title', $site['seo']['title'])
@section('description', $site['seo']['description'])

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200 bg-white" aria-labelledby="hero-title">
        <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
            <div class="absolute inset-0 bg-[linear-gradient(to_bottom,#ffffff,transparent_55%)]"></div>
            <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full bg-blue-50 blur-3xl"></div>
            <div class="absolute -left-40 top-40 h-80 w-80 rounded-full bg-slate-100 blur-3xl"></div>
        </div>

        <div class="mx-auto grid w-full max-w-7xl gap-14 px-5 py-20 sm:px-8 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)] lg:items-center lg:py-28">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-slate-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-blue-600" aria-hidden="true"></span>
                    {{ $site['role'] }}
                </p>

                <h1 id="hero-title" class="mt-6 max-w-2xl text-4xl font-semibold leading-[1.1] tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                    Software web bien construido,
                    <span class="text-blue-600">sin atajos</span>.
                </h1>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg">
                    {{ $site['description'] }}
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-3">
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                        Hablemos de tu proyecto
                        <x-ui.icon name="arrow-up-right" :size="17" />
                    </a>
                    <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                        Ver proyectos
                        <x-ui.icon name="arrow-right" :size="17" />
                    </a>
                </div>

                <dl class="mt-12 grid max-w-xl grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white/80 p-4">
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">Backend</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">Laravel · PHP</dd>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white/80 p-4">
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">Frontend</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">Tailwind · Alpine</dd>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white/80 p-4">
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-500">Gestión</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">Filament CMS</dd>
                    </div>
                </dl>
            </div>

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
                    <pre class="overflow-x-auto p-6 font-mono text-[13px] leading-relaxed text-slate-300"><code><span class="text-slate-500">&lt;?php</span>

<span class="text-slate-500">declare(strict_types=1);</span>

<span class="text-blue-400">final class</span> <span class="text-white">Project</span>
{
    <span class="text-blue-400">public function</span> <span class="text-white">__construct</span>(
        <span class="text-blue-400">public readonly</span> <span class="text-white">string</span> $title,
        <span class="text-blue-400">public readonly</span> <span class="text-white">string</span> $slug,
        <span class="text-blue-400">public readonly ?</span><span class="text-white">string</span> $summary,
    ) {}
}</code></pre>
                    <div class="flex items-center justify-between border-t border-white/10 px-5 py-3 font-mono text-[11px] text-slate-400">
                        <span>main</span>
                        <span>Laravel 12 · PHP 8.4</span>
                    </div>
                </div>

                <div class="absolute -bottom-5 -left-5 hidden items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-lg sm:flex">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-blue-50 text-blue-600">
                        <x-ui.icon name="gauge" :size="20" />
                    </span>
                    <span class="text-sm">
                        <strong class="block font-semibold text-slate-900">Rendimiento</strong>
                        <span class="text-slate-500">Medido, no prometido</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    @if ($site['is_placeholder'])
        <div class="border-b border-amber-200 bg-amber-50">
            <div class="mx-auto flex w-full max-w-7xl items-start gap-3 px-5 py-4 sm:px-8">
                <x-ui.icon name="spark" :size="18" class="mt-0.5 shrink-0 text-amber-600" />
                <p class="text-sm leading-relaxed text-amber-900">
                    <strong class="font-semibold">Sitio en construcción.</strong>
                    La identidad profesional, los proyectos y los artículos se publicarán desde el panel de administración en las etapas E2–E4. Por ahora no hay datos profesionales publicados y el sitio se mantiene fuera de los buscadores.
                </p>
            </div>
        </div>
    @endif

    <section class="border-b border-slate-200 bg-slate-50" aria-labelledby="explore-title">
        <div class="mx-auto w-full max-w-7xl px-5 py-20 sm:px-8">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Estructura del portal</p>
                <h2 id="explore-title" class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                    Qué encontrarás aquí
                </h2>
                <p class="mt-4 text-base leading-relaxed text-slate-600">
                    Este portal reúne perfil profesional, servicios, casos de estudio y contenidos técnicos. Cada sección se publica únicamente con información verificada y administrada desde el CMS.
                </p>
            </div>

            <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @php
                    $sections = [
                        ['title' => 'Perfil profesional', 'description' => 'Trayectoria, formación, tecnologías y currículum descargable.', 'icon' => 'briefcase', 'route' => 'profile', 'stage' => 'E2'],
                        ['title' => 'Servicios', 'description' => 'Alcance, entregables y proceso de trabajo, sin promesas genéricas.', 'icon' => 'layers', 'route' => 'services.index', 'stage' => 'E3'],
                        ['title' => 'Proyectos', 'description' => 'Casos de estudio con problema, decisión técnica y resultados verificables.', 'icon' => 'code', 'route' => 'projects.index', 'stage' => 'E3'],
                    ];
                @endphp

                @foreach ($sections as $section)
                    <a href="{{ route($section['route']) }}" class="group rounded-2xl border border-slate-200 bg-white p-6 transition hover:border-blue-200 hover:shadow-lg hover:shadow-slate-900/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                        <div class="flex items-start justify-between gap-4">
                            <span class="grid h-11 w-11 place-items-center rounded-xl bg-blue-50 text-blue-600">
                                <x-ui.icon :name="$section['icon']" :size="21" />
                            </span>
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-500">{{ $section['stage'] }}</span>
                        </div>
                        <h3 class="mt-5 text-lg font-semibold text-slate-900">{{ $section['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $section['description'] }}</p>
                        <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600">
                            Ver sección
                            <x-ui.icon name="arrow-right" :size="15" class="transition group-hover:translate-x-0.5" />
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white" aria-labelledby="principles-title">
        <div class="mx-auto grid w-full max-w-7xl gap-12 px-5 py-20 sm:px-8 lg:grid-cols-2 lg:items-center">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Cómo se construye</p>
                <h2 id="principles-title" class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                    Base técnica antes que escaparate
                </h2>
                <p class="mt-4 max-w-xl text-base leading-relaxed text-slate-600">
                    El portal se desarrolla por etapas verificables: primero la base técnica y la seguridad, después los contenidos y finalmente la publicación. Nada se presenta como terminado si no lo está.
                </p>

                <ul class="mt-8 space-y-4">
                    @foreach ([
                        'Contenido administrable sin editar código.',
                        'Accesibilidad, SEO y rendimiento como requisitos, no como extras.',
                        'Seguridad desde el primer despliegue: roles, MFA y sesiones protegidas.',
                        'Sin datos profesionales, clientes ni métricas inventadas.',
                    ] as $principle)
                        <li class="flex items-start gap-3 text-sm leading-relaxed text-slate-700">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-blue-50 text-blue-600">
                                <x-ui.icon name="check" :size="13" />
                            </span>
                            {{ $principle }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-8">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-sm font-semibold text-slate-900">Proyectos publicados</span>
                    <span class="rounded-full bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-500 ring-1 ring-slate-200">E3</span>
                </div>
                <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                    <span class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-slate-100 text-slate-400">
                        <x-ui.icon name="code" :size="22" />
                    </span>
                    <p class="mt-4 text-sm font-semibold text-slate-900">Todavía no hay proyectos publicados</p>
                    <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-slate-500">
                        Los casos de estudio se publicarán cuando estén documentados y autorizados. No se muestran ejemplos ficticios.
                    </p>
                    <a href="{{ route('contact') }}" class="mt-6 inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                        Hablar de un proyecto
                        <x-ui.icon name="arrow-up-right" :size="15" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-900" aria-labelledby="cta-title">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-start justify-between gap-8 px-5 py-16 sm:px-8 lg:flex-row lg:items-center">
            <div>
                <h2 id="cta-title" class="max-w-2xl text-3xl font-semibold tracking-tight text-white sm:text-4xl">
                    ¿Tienes un proyecto web en mente?
                </h2>
                <p class="mt-3 max-w-xl text-base leading-relaxed text-slate-300">
                    Cuéntame qué necesitas y en qué punto estás. Te responderé con un siguiente paso concreto.
                </p>
            </div>
            <a href="{{ route('contact') }}" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                Ir a contacto
                <x-ui.icon name="arrow-up-right" :size="17" />
            </a>
        </div>
    </section>
@endsection
