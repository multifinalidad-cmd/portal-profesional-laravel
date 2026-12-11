@php
    $footerMenu = $site['menus']['footer'];
    $year = now()->year;
@endphp

<footer class="border-t border-slate-200 bg-white">
    <div class="mx-auto w-full max-w-7xl px-5 py-14 sm:px-8">
        <div class="grid gap-10 lg:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)_minmax(0,1fr)]">
            <div>
                <x-site.brand variant="dark" />

                <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-600">
                    {{ $site['description'] }}
                </p>

                @if ($site['location'] || $site['hours'])
                    <ul class="mt-4 space-y-1.5 text-sm text-slate-500">
                        @if ($site['location'])
                            <li class="flex items-center gap-2">
                                <x-ui.icon name="map-pin" :size="15" />
                                {{ $site['location'] }}
                            </li>
                        @endif
                        @if ($site['hours'])
                            <li class="flex items-center gap-2">
                                <x-ui.icon name="clock" :size="15" />
                                {{ $site['hours'] }}
                            </li>
                        @endif
                    </ul>
                @endif
            </div>

            @if ($footerMenu !== [])
                <nav aria-label="Navegación del pie de página">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-900">Secciones</h2>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        @foreach ($footerMenu as $item)
                            <li>
                                <a
                                    href="{{ $item['url'] }}"
                                    @if ($item['external']) target="_blank" rel="noopener noreferrer" @endif
                                    class="text-slate-600 transition hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600"
                                >
                                    {{ $item['label'] }}
                                </a>
                            </li>
                            @foreach ($item['children'] as $child)
                                <li class="pl-4">
                                    <a
                                        href="{{ $child['url'] }}"
                                        @if ($child['external']) target="_blank" rel="noopener noreferrer" @endif
                                        class="text-slate-600 transition hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600"
                                    >
                                        {{ $child['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        @endforeach
                    </ul>
                </nav>
            @endif

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-900">Contacto</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    @if ($site['email'])
                        <li>
                            <a href="mailto:{{ $site['email'] }}" class="inline-flex items-center gap-2 text-slate-600 transition hover:text-slate-900">
                                <x-ui.icon name="mail" :size="15" />
                                {{ $site['email'] }}
                            </a>
                        </li>
                    @endif
                    @if ($site['phone'] && $site['phone_href'])
                        <li>
                            <a href="{{ $site['phone_href'] }}" class="inline-flex items-center gap-2 text-slate-600 transition hover:text-slate-900">
                                <x-ui.icon name="phone" :size="15" />
                                {{ $site['phone'] }}
                            </a>
                        </li>
                    @endif
                    @if ($site['whatsapp_url'])
                        <li>
                            <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-slate-600 transition hover:text-slate-900">
                                <x-ui.icon name="whatsapp" :size="15" />
                                WhatsApp
                            </a>
                        </li>
                    @endif
                    @foreach ($site['socials'] as $social)
                        <li>
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-slate-600 transition hover:text-slate-900">
                                <x-ui.icon :name="$social['icon']" :size="15" />
                                {{ $social['label'] }}
                            </a>
                        </li>
                    @endforeach
                    @if (! $site['email'] && ! $site['phone'] && ! $site['whatsapp_url'] && $site['socials'] === [])
                        <li>
                            <a href="{{ route('quote') }}" class="inline-flex items-center gap-2 text-slate-600 transition hover:text-slate-900">
                                <x-ui.icon name="mail" :size="15" />
                                Cotizar un proyecto
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-4 border-t border-slate-200 pt-6 text-xs text-slate-500 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
            <p>
                © {{ $year }} {{ $site['display_name'] }}. Todos los derechos reservados.
                @if (filled($site['footer_text']))
                    <span class="block pt-1">{{ $site['footer_text'] }}</span>
                @endif
            </p>

            <nav aria-label="Información legal" class="flex flex-wrap items-center gap-x-5 gap-y-2">
                @foreach ($site['legal_pages'] as $legalPage)
                    <a
                        href="{{ $legalPage['url'] }}"
                        class="text-slate-600 transition hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600"
                    >
                        {{ $legalPage['title'] }}
                    </a>
                @endforeach
                <button
                    type="button"
                    data-open-cookie-preferences
                    class="text-slate-600 transition hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600"
                >
                    Preferencias de cookies
                </button>
            </nav>

            <p class="flex items-center gap-1.5">
                <x-ui.icon name="code" :size="14" />
                Hecho con Laravel y Filament
            </p>
        </div>
    </div>
</footer>
