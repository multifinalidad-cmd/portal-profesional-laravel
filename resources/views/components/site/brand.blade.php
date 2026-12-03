@props(['variant' => 'light', 'link' => true])

@php
    $logoUrl = $variant === 'dark' ? $site['logo_dark_url'] : $site['logo_light_url'];
    $logoUrl = $logoUrl ?: $site['logo_light_url'];
    $href = $link ? route('home') : null;
    $tag = $link ? 'a' : 'span';
    $logoClasses = $variant === 'dark' ? 'h-12 w-auto max-w-[14rem]' : 'h-10 w-auto max-w-[13rem] sm:h-12';
@endphp

<{{ $tag }}
    @if ($link) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent-600']) }}
>
    @if ($logoUrl)
        <img src="{{ $logoUrl }}" alt="{{ $site['brand'] }}" class="{{ $logoClasses }} object-contain" width="125" height="40">
    @else
        <span class="grid h-9 w-9 place-items-center rounded-xl bg-slate-900 font-mono text-[11px] font-bold tracking-tighter text-white" aria-hidden="true">&lt;/&gt;</span>
        <span class="text-sm font-semibold tracking-tight text-slate-900">{{ $site['brand'] }}</span>
    @endif
</{{ $tag }}>
