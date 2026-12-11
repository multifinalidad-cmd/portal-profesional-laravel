@php
    $cookiesPage = collect($site['legal_pages'])->firstWhere('slug', 'politica-de-cookies');
    $analyticsAvailable = config('analytics.enabled')
        && preg_match('/^G-[A-Z0-9]{6,}$/', (string) config('analytics.ga4_id')) === 1;
    $adsAvailable = config('adsense.enabled')
        && preg_match('/^ca-pub-\d{10,20}$/', (string) config('adsense.client')) === 1;
    $hasOptionalCookies = $analyticsAvailable || $adsAvailable;
@endphp

<div
    x-data="cookieConsent({ hasOptions: @js($hasOptionalCookies) })"
    x-show="visible"
    x-cloak
    data-js-only
    @keydown.escape.window="visible = false"
    class="fixed inset-x-0 bottom-0 z-50 px-4 pb-4 sm:px-6"
    role="region"
    aria-label="Preferencias de cookies"
>
    <div class="mx-auto w-full max-w-3xl rounded-2xl border border-slate-200 bg-white p-5 shadow-2xl shadow-slate-900/10 sm:p-6">
        <div class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-accent-50 text-accent-700">
                <x-ui.icon name="shield" :size="18" />
            </span>
            <div class="min-w-0">
                <h2 x-ref="heading" tabindex="-1" class="text-base font-semibold text-slate-900">
                    Cookies y privacidad
                </h2>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                    Usamos cookies necesarias para que el sitio funcione. Si nos das permiso, también podríamos usar cookies de analítica y publicidad.
                    Puedes cambiar tu elección cuando quieras desde «Preferencias de cookies» en el pie de página.
                    @if ($cookiesPage)
                        <a href="{{ $cookiesPage['url'] }}" class="font-medium text-accent-700 underline underline-offset-2 hover:text-accent-600">
                            Leer la política de cookies
                        </a>.
                    @endif
                </p>
            </div>
        </div>

        <div class="mt-4 flex flex-wrap gap-2">
            <button
                type="button"
                @click="acceptAll()"
                class="inline-flex items-center justify-center rounded-full bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-900"
            >
                Aceptar todas
            </button>
            <button
                type="button"
                @click="necessaryOnly()"
                class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-900"
            >
                Solo necesarias
            </button>
            @if ($hasOptionalCookies)
                <button
                    type="button"
                    @click="showPreferences = ! showPreferences"
                    :aria-expanded="showPreferences.toString()"
                    aria-controls="cookie-preferences"
                    class="inline-flex items-center justify-center rounded-full px-4 py-2.5 text-sm font-semibold text-accent-700 transition hover:bg-accent-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600"
                >
                    Preferencias
                </button>
            @endif
        </div>

        <div id="cookie-preferences" x-show="showPreferences" x-cloak class="mt-4 space-y-3 border-t border-slate-100 pt-4">
            <label class="flex items-start gap-3 text-sm text-slate-700">
                <input type="checkbox" checked disabled class="mt-0.5 h-4 w-4 rounded border-slate-300 text-accent-600">
                <span>
                    <span class="font-semibold text-slate-900">Necesarias</span>
                    <span class="block text-xs leading-relaxed text-slate-500">Sesión, seguridad y tus preferencias de cookies. No se pueden desactivar.</span>
                </span>
            </label>

            @if ($analyticsAvailable)
                <label class="flex items-start gap-3 text-sm text-slate-700">
                    <input
                        type="checkbox"
                        x-model="analytics"
                        x-ref="analyticsToggle"
                        class="mt-0.5 h-4 w-4 rounded border-slate-300 text-accent-600 focus:ring-2 focus:ring-accent-600"
                    >
                    <span>
                        <span class="font-semibold text-slate-900">Analítica</span>
                        <span class="block text-xs leading-relaxed text-slate-500">Nos ayuda a entender, de forma agregada, qué páginas se usan. No envía datos personales.</span>
                    </span>
                </label>
            @endif

            @if ($adsAvailable)
                <label class="flex items-start gap-3 text-sm text-slate-700">
                    <input
                        type="checkbox"
                        x-model="ads"
                        class="mt-0.5 h-4 w-4 rounded border-slate-300 text-accent-600 focus:ring-2 focus:ring-accent-600"
                    >
                    <span>
                        <span class="font-semibold text-slate-900">Publicidad</span>
                        <span class="block text-xs leading-relaxed text-slate-500">Permite cargar anuncios de Google y sus cookies de medición.</span>
                    </span>
                </label>
            @endif

            <div class="flex flex-wrap gap-2 pt-1">
                <button
                    type="button"
                    @click="savePreferences()"
                    class="inline-flex items-center justify-center rounded-full bg-accent-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-accent-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-600"
                >
                    Guardar preferencias
                </button>
                @unless ($hasOptionalCookies)
                    <button
                        type="button"
                        @click="visible = false"
                        class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:text-slate-900"
                    >
                        Cerrar
                    </button>
                @endunless
            </div>
        </div>
    </div>
</div>
