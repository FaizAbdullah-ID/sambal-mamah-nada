@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Katalog Varian', 'route' => 'katalog'],
        ['label' => 'Lokasi Toko', 'route' => 'lokasi'],
        ['label' => 'Kontak', 'route' => 'kontak'],
    ];
    $waNavbar = 'https://wa.me/' . config('sambal.kontak.wa_link', '6285555516689') . '?text=' . rawurlencode(config('sambal.kontak.wa_default_msg', 'Halo Mamah Nada, saya mau pesan Sambal.'));
@endphp

<header
    class="fixed top-0 left-0 right-0 w-full z-50 bg-parchment-base/95 backdrop-blur-md shadow-[0_2px_12px_rgba(35,24,21,0.06)]">
    <div
        class="h-20 w-full max-w-[1240px] mx-auto px-margin md:px-margin-desktop flex items-center justify-between gap-space-md">

        <a href="{{ route('home') }}" class="flex items-center gap-space-sm group text-left">
            <div
                class="w-11 h-11 rounded-full bg-primary flex items-center justify-center shadow-sm ring-2 ring-pastry-gold/60">
                <span class="material-symbols-outlined text-parchment-base text-[22px]">set_meal</span>
            </div>
            <div class="flex flex-col">
                <span
                    class="font-headline-sm text-headline-sm text-primary tracking-tight leading-none group-hover:text-primary-container transition-colors">{{ config('sambal.brand') }}</span>
                <span
                    class="font-label-sm text-label-sm text-secondary uppercase tracking-widest mt-1">{{ config('sambal.tagline') }}</span>
            </div>
        </a>

        <nav class="hidden xl:flex items-center gap-1">
            @foreach ($navItems as $item)
                @php
                    $url = Route::has($item['route']) ? route($item['route']) : '#';
                    $active = request()->routeIs($item['route']);
                @endphp
                <a href="{{ $url }}" @if ($active) aria-current="page" @endif class="px-3.5 py-2 font-label-lg text-label-lg transition-all rounded-lg {{ $active
                    ? 'bg-surface-container-high text-primary font-bold shadow-sm'
                    : 'text-on-surface-variant hover:text-primary hover:bg-surface-container' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-space-md">
            <a href="{{ $waNavbar }}" target="_blank" rel="noopener noreferrer"
                class="hidden sm:inline-flex items-center gap-space-xs px-5 py-2.5 rounded-full bg-secondary-container text-on-secondary-container hover:bg-pastry-gold hover:text-spiced-clove transition-all font-label-lg text-label-lg shadow-[0_4px_16px_rgba(245,163,30,0.25)] hover:shadow-[0_6px_20px_rgba(245,163,30,0.35)] active:scale-95">
                <span class="material-symbols-outlined text-[18px]">chat</span>
                <span>Pesan via WhatsApp</span>
            </a>
            <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
            </div>
        </div>
    </div>
    <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-primary-container/40 to-transparent"></div>
</header>