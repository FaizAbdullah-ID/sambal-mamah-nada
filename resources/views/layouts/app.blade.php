<!DOCTYPE html>
<html class="scroll-smooth" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('sambal.brand') . ' - ' . config('sambal.tagline') . ' | ' . config('sambal.asal'))</title>
    <meta name="description" content="@yield('description', config('sambal.deskripsi_singkat'))">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-mamahnada.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Domine:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">

    <style>
        html, body { margin: 0; padding: 0; }
        body { overscroll-behavior: none; }
        main > :first-child { margin-top: 0 !important; }
        main > :last-child { margin-bottom: 0 !important; }
        ::-webkit-scrollbar { display: none; }
    </style>

    {{-- Tailwind CDN (sementara). Untuk produksi, pasang Tailwind lewat Vite. --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/tailwind-config.js') }}"></script>

    @stack('head')
</head>
<body class="bg-parchment-base font-body-md text-on-surface antialiased selection:bg-secondary-fixed selection:text-on-secondary-fixed">

    @include('partials.header')

    <main class="w-full pt-20 bg-parchment-base min-h-screen">
        <div class="flex flex-col w-full">
            @yield('content')
        </div>
    </main>

    @include('partials.whatsapp-float')
    @include('partials.footer')

    @stack('scripts')
</body>
</html>
