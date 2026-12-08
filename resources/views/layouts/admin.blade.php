<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') — {{ config('sambal.brand') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Domine:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/tailwind-config.js') }}"></script>
</head>
<body class="bg-parchment-base text-on-surface antialiased min-h-screen flex flex-col md:flex-row">

    {{-- Sidebar --}}
    <aside class="w-full md:w-64 bg-primary text-parchment-base flex-shrink-0 flex flex-col justify-between">
        <div>
            <div class="p-6 border-b border-white/10 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-pastry-gold flex items-center justify-center text-spiced-clove">
                    <span class="material-symbols-outlined text-[22px]">admin_panel_settings</span>
                </div>
                <div>
                    <div class="font-headline-sm text-base font-bold leading-tight">{{ config('sambal.brand') }}</div>
                    <div class="text-xs text-parchment-base/75">Panel Admin</div>
                </div>
            </div>

            <nav class="p-4 space-y-1.5">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-white/15 text-white' : 'text-parchment-base/80 hover:bg-white/10 hover:text-white' }}">
                    <span class="material-symbols-outlined text-[20px]">dashboard</span>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.produk.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.produk.*') ? 'bg-white/15 text-white' : 'text-parchment-base/80 hover:bg-white/10 hover:text-white' }}">
                    <span class="material-symbols-outlined text-[20px]">inventory_2</span>
                    <span>Kelola Produk</span>
                </a>
                @php
                    $unreadFeedbackCount = \App\Models\Feedback::where('is_read', false)->count();
                    $unreadChatCount = \App\Models\ChatMessage::where('sender', 'user')->where('is_read', false)->count();
                @endphp
                <a href="{{ route('admin.feedback.index') }}"
                    class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.feedback.*') ? 'bg-white/15 text-white' : 'text-parchment-base/80 hover:bg-white/10 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">rate_review</span>
                        <span>Kritik &amp; Saran</span>
                    </span>
                    @if ($unreadFeedbackCount > 0)
                        <span class="px-2 py-0.5 rounded-full bg-pastry-gold text-spiced-clove text-[11px] font-bold">{{ $unreadFeedbackCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.chat.index') }}"
                    class="flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.chat.*') ? 'bg-white/15 text-white' : 'text-parchment-base/80 hover:bg-white/10 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">forum</span>
                        <span>Chat Pelanggan</span>
                    </span>
                    @if ($unreadChatCount > 0)
                        <span class="px-2 py-0.5 rounded-full bg-pastry-gold text-spiced-clove text-[11px] font-bold">{{ $unreadChatCount }}</span>
                    @endif
                </a>
                <a href="{{ route('home') }}" target="_blank"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-parchment-base/80 hover:bg-white/10 hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-[20px]">open_in_new</span>
                    <span>Lihat Website</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-white/10">
            <div class="px-4 py-2 text-xs text-parchment-base/70 mb-2">
                Masuk sebagai <strong class="text-white block truncate">{{ auth()->user()->name }}</strong>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-parchment-base/90 hover:bg-red-900/60 hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 p-6 md:p-10 overflow-x-hidden">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px]">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    @include('admin.partials.chat-float')

</body>
</html>
