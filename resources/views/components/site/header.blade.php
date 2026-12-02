@php
    $navigation = [
        ['route' => 'home', 'label' => 'Inicio'],
        ['route' => 'profile', 'label' => 'Perfil'],
        ['route' => 'services.index', 'label' => 'Servicios'],
        ['route' => 'projects.index', 'label' => 'Proyectos'],
        ['route' => 'blog.index', 'label' => 'Blog'],
        ['route' => 'contact', 'label' => 'Contacto'],
    ];
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/90 backdrop-blur">
    <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-6 px-5 sm:px-8">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600" aria-label="{{ $site['brand'] }} — Inicio">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-slate-900 font-mono text-[11px] font-bold tracking-tighter text-white" aria-hidden="true">&lt;/&gt;</span>
            <span class="text-sm font-semibold tracking-tight text-slate-900">{{ $site['brand'] }}</span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Navegación principal">
            @foreach ($navigation as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'rounded-full px-3.5 py-2 text-sm font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600',
                        'bg-slate-100 text-slate-900' => request()->routeIs($item['route']),
                        'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! request()->routeIs($item['route']),
                    ])
                    @if (request()->routeIs($item['route'])) aria-current="page" @endif
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('contact') }}" class="hidden items-center gap-1.5 rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:inline-flex">
                Hablemos
                <x-ui.icon name="arrow-up-right" :size="15" />
            </a>

            <button
                type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded-full text-slate-700 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 lg:hidden"
                @click="open = ! open"
                :aria-expanded="open.toString()"
                aria-controls="menu-movil"
                aria-label="Abrir menú de navegación"
            >
                <x-ui.icon name="menu" :size="22" x-show="! open" />
                <x-ui.icon name="close" :size="22" x-show="open" x-cloak />
            </button>
        </div>
    </div>

    <div
        id="menu-movil"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="border-t border-slate-200 bg-white lg:hidden"
    >
        <nav class="mx-auto w-full max-w-7xl px-5 py-4 sm:px-8" aria-label="Navegación móvil">
            @foreach ($navigation as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @click="open = false"
                    @class([
                        'flex items-center justify-between rounded-xl px-3 py-3 text-base font-medium transition',
                        'bg-slate-100 text-slate-900' => request()->routeIs($item['route']),
                        'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! request()->routeIs($item['route']),
                    ])
                    @if (request()->routeIs($item['route'])) aria-current="page" @endif
                >
                    {{ $item['label'] }}
                    <x-ui.icon name="arrow-up-right" :size="16" />
                </a>
            @endforeach

            <a href="{{ route('contact') }}" @click="open = false" class="mt-3 flex items-center justify-center gap-2 rounded-full bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                Hablemos de tu proyecto
                <x-ui.icon name="arrow-up-right" :size="16" />
            </a>
        </nav>
    </div>
</header>
