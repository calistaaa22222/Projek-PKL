@php
    $logo   = filament()->getBrandLogo();                // di-set dari AdminPanelProvider
    $height = filament()->getBrandLogoHeight() ?? '48px';
@endphp

<a href="{{ filament()->getHomeUrl() }}" class="fi-topbar-logo flex items-center gap-3">
    @if ($logo)
        <img src="{{ $logo }}" alt="{{ filament()->getBrandName() }}" style="height: {{ $height }};" />
    @else
        {{-- fallback kalau logo belum di-set --}}
        <x-filament-panels::logo />
    @endif

    {{-- TEKS DI SAMPING LOGO --}}
    <span class="hidden sm:block whitespace-normal leading-tight font-semibold text-sm text-black">
        Badan Pusat Statistik<br>
        Provinsi Sumatera Utara
    </span>
</a>
