@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Katalog Varian', 'route' => 'katalog'],
        ['label' => 'Lokasi Toko', 'route' => 'lokasi'],
        ['label' => 'Kontak', 'route' => 'kontak'],
        ['label' => 'Kritik & Saran', 'route' => 'feedback.index'],
    ];
    $waNavbar = 'https://wa.me/' . config('sambal.kontak.wa_link', '6285555516689') . '?text=' . rawurlencode(config('sambal.kontak.wa_default_msg', 'Halo Mamah Nada, saya mau pesan Sambal.'));
@endphp

<header
    class="fixed top-0 left-0 right-0 w-full z-50 bg-parchment-base/95 backdrop-blur-md shadow-[0_2px_12px_rgba(35,24,21,0.06)]">
    <div
        class="h-20 w-full px-4 sm:px-6 lg:px-10 flex items-center justify-between gap-space-md">

        <a href="{{ route('home') }}" class="flex items-center gap-space-sm group text-left">
            <img src="{{ asset('images/logo-mamahnada.jpg') }}" alt="Logo {{ config('sambal.brand') }}"
                class="w-11 h-11 rounded-full object-cover shadow-sm ring-2 ring-pastry-gold/60 bg-white">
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
            <div class="relative" id="auth-menu-wrapper">
                <button type="button" id="auth-menu-btn"
                    onclick="document.getElementById('auth-dropdown').classList.toggle('hidden')"
                    aria-label="Menu Akun"
                    class="w-9 h-9 rounded-full bg-primary hover:bg-primary-container flex items-center justify-center transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-pastry-gold">
                    <span class="material-symbols-outlined text-on-primary text-[19px]">person</span>
                </button>

                <div id="auth-dropdown"
                    class="hidden absolute right-0 mt-2 w-56 rounded-2xl bg-white shadow-[0_10px_30px_rgba(35,24,21,0.12)] border border-parchment-container py-2 z-50">
                    @auth
                        <div class="px-4 py-2.5 border-b border-parchment-container">
                            <p class="text-xs text-on-surface-variant">Masuk sebagai</p>
                            <p class="text-sm font-semibold text-primary truncate">{{ auth()->user()->name }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-on-surface hover:bg-parchment-base hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[18px]">manage_accounts</span>
                            <span>Edit Profil</span>
                        </a>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-on-surface hover:bg-parchment-base hover:text-primary transition-colors">
                                <span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
                                <span>Dashboard Admin</span>
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors text-left">
                                <span class="material-symbols-outlined text-[18px]">logout</span>
                                <span>Keluar</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-on-surface hover:bg-parchment-base hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[18px]">login</span>
                            <span>Masuk</span>
                        </a>
                        <a href="{{ route('register') }}"
                            class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-on-surface hover:bg-parchment-base hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[18px]">person_add</span>
                            <span>Daftar Akun</span>
                        </a>
                    @endauth
                </div>
            </div>
            <script>
                document.addEventListener('click', function (e) {
                    const wrapper = document.getElementById('auth-menu-wrapper');
                    const dropdown = document.getElementById('auth-dropdown');
                    if (wrapper && dropdown && !wrapper.contains(e.target)) {
                        dropdown.classList.add('hidden');
                    }
                });
            </script>
        </div>
    </div>
    <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-primary-container/40 to-transparent"></div>
</header>