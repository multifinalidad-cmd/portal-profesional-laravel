<footer class="border-t border-slate-200 bg-white">
    <div class="mx-auto w-full max-w-7xl px-5 py-14 sm:px-8">
        <div class="grid gap-10 lg:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)_minmax(0,1fr)]">
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-slate-900 font-mono text-[11px] font-bold tracking-tighter text-white" aria-hidden="true">&lt;/&gt;</span>
                    <span class="text-sm font-semibold tracking-tight text-slate-900">{{ $site['brand'] }}</span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-600">
                    {{ $site['role'] }}. Base técnica construida con Laravel, Filament y Tailwind CSS.
                </p>
                <p class="mt-4 text-sm text-slate-500">
                    {{ $site['location'] }}
                </p>
            </div>

            <nav aria-label="Navegación del pie de página">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-900">Secciones</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    @foreach ([
                        ['route' => 'home', 'label' => 'Inicio'],
                        ['route' => 'profile', 'label' => 'Perfil'],
                        ['route' => 'services.index', 'label' => 'Servicios'],
                        ['route' => 'projects.index', 'label' => 'Proyectos'],
                        ['route' => 'blog.index', 'label' => 'Blog'],
                        ['route' => 'contact', 'label' => 'Contacto'],
                    ] as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="text-slate-600 transition hover:text-slate-900">{{ $item['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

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
                    @if ($site['phone'])
                        <li>
                            <a href="tel:{{ str_replace(' ', '', $site['phone']) }}" class="inline-flex items-center gap-2 text-slate-600 transition hover:text-slate-900">
                                <x-ui.icon name="phone" :size="15" />
                                {{ $site['phone'] }}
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
                    @if (! $site['email'] && ! $site['phone'] && $site['socials'] === [])
                        <li>
                            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-slate-600 transition hover:text-slate-900">
                                <x-ui.icon name="mail" :size="15" />
                                Formulario de contacto
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-3 border-t border-slate-200 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ now()->year }} {{ $site['name'] }}. Todos los derechos reservados.</p>
            <p class="flex items-center gap-1.5">
                <x-ui.icon name="code" :size="14" />
                Hecho con Laravel y Filament
            </p>
        </div>
    </div>
</footer>
