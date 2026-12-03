@php
    $headerMenu = $site['menus']['header'];
    $isActive = fn (array $item): bool => request()->url() === $item['url'];
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/90 backdrop-blur">
    <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-6 px-5 sm:px-8">
        <x-site.brand />

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Navegación principal">
            @foreach ($headerMenu as $item)
                @if (! empty($item['children']))
                    <div class="group relative">
                        <a
                            href="{{ $item['url'] }}"
                            @class([
                                'inline-flex items-center gap-1 rounded-full px-3.5 py-2 text-sm font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600',
                                'bg-slate-100 text-slate-900' => $isActive($item),
                                'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! $isActive($item),
                            ])
                            aria-haspopup="true"
                            @if ($isActive($item)) aria-current="page" @endif
                        >
                            {{ $item['label'] }}
                            <x-ui.icon name="chevron-down" :size="14" />
                        </a>

                        <div class="invisible absolute left-0 top-full z-50 w-60 translate-y-1 pt-2 opacity-0 transition group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                            <div class="rounded-2xl border border-slate-200 bg-white p-2 shadow-lg shadow-slate-900/5">
                                @foreach ($item['children'] as $child)
                                    <a
                                        href="{{ $child['url'] }}"
                                        @if ($child['external']) target="_blank" rel="noopener noreferrer" @endif
                                        class="flex items-center justify-between gap-2 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600"
                                    >
                                        {{ $child['label'] }}
                                        @if ($child['external'])
                                            <x-ui.icon name="external-link" :size="14" />
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <a
                        href="{{ $item['url'] }}"
                        @if ($item['external']) target="_blank" rel="noopener noreferrer" @endif
                        @class([
                            'rounded-full px-3.5 py-2 text-sm font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600',
                            'bg-slate-100 text-slate-900' => $isActive($item),
                            'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! $isActive($item),
                        ])
                        @if ($isActive($item)) aria-current="page" @endif
                    >
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            @if (filled($site['header_cta_label']) && \Illuminate\Support\Facades\Route::has('contact'))
                <a href="{{ route('contact') }}" class="hidden items-center gap-1.5 rounded-full bg-accent-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-accent-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600 sm:inline-flex">
                    {{ $site['header_cta_label'] }}
                    <x-ui.icon name="arrow-up-right" :size="15" />
                </a>
            @endif

            <button
                type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded-full text-slate-700 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600 lg:hidden"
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
            @foreach ($headerMenu as $item)
                <a
                    href="{{ $item['url'] }}"
                    @if ($item['external']) target="_blank" rel="noopener noreferrer" @endif
                    @click="open = false"
                    @class([
                        'flex items-center justify-between rounded-xl px-3 py-3 text-base font-medium transition',
                        'bg-slate-100 text-slate-900' => $isActive($item),
                        'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! $isActive($item),
                    ])
                    @if ($isActive($item)) aria-current="page" @endif
                >
                    {{ $item['label'] }}
                    <x-ui.icon name="arrow-up-right" :size="16" />
                </a>

                @foreach ($item['children'] as $child)
                    <a
                        href="{{ $child['url'] }}"
                        @if ($child['external']) target="_blank" rel="noopener noreferrer" @endif
                        @click="open = false"
                        class="flex items-center justify-between rounded-xl py-2.5 pl-7 pr-3 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900"
                    >
                        {{ $child['label'] }}
                        @if ($child['external'])
                            <x-ui.icon name="external-link" :size="14" />
                        @endif
                    </a>
                @endforeach
            @endforeach

            @if (filled($site['header_cta_label']) && \Illuminate\Support\Facades\Route::has('contact'))
                <a href="{{ route('contact') }}" @click="open = false" class="mt-3 flex items-center justify-center gap-2 rounded-full bg-accent-600 px-4 py-3 text-sm font-semibold text-white hover:bg-accent-700">
                    {{ $site['header_cta_label'] }}
                    <x-ui.icon name="arrow-up-right" :size="16" />
                </a>
            @endif
        </nav>
    </div>
</header>
