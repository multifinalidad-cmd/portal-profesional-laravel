@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginación de proyectos" class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-slate-600">
            Mostrando
            @if ($paginator->firstItem())
                <span class="font-semibold text-slate-900">{{ $paginator->firstItem() }}</span>
                a
                <span class="font-semibold text-slate-900">{{ $paginator->lastItem() }}</span>
            @else
                <span class="font-semibold text-slate-900">{{ $paginator->count() }}</span>
            @endif
            de
            <span class="font-semibold text-slate-900">{{ $paginator->total() }}</span>
            {{ $paginator->total() === 1 ? 'proyecto' : 'proyectos' }}
        </p>

        <ul class="flex flex-wrap items-center gap-1.5">
            {{-- Previous Page Link --}}
            <li>
                @if ($paginator->onFirstPage())
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-400" aria-disabled="true">
                        <x-ui.icon name="arrow-left" :size="14" />
                        Anterior
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                        <x-ui.icon name="arrow-left" :size="14" />
                        Anterior
                    </a>
                @endif
            </li>

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li>
                        <span class="inline-flex items-center px-2 text-xs font-semibold text-slate-400" aria-hidden="true">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span class="inline-flex min-w-9 items-center justify-center rounded-full bg-slate-900 px-3 py-2 text-xs font-semibold text-white" aria-current="page">
                                    {{ $page }}
                                    <span class="sr-only">(página actual)</span>
                                </span>
                            @else
                                <a href="{{ $url }}" class="inline-flex min-w-9 items-center justify-center rounded-full border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50" aria-label="Ir a la página {{ $page }}">
                                    {{ $page }}
                                </a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">
                        Siguiente
                        <x-ui.icon name="arrow-right" :size="14" />
                    </a>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-400" aria-disabled="true">
                        Siguiente
                        <x-ui.icon name="arrow-right" :size="14" />
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
