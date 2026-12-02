<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('sambal.brand') . ' — Sambal Kemasan Khas Balikpapan')</title>
    <meta name="description" content="@yield('meta_description', config('sambal.seo.description', 'Sambal Mamah Nada — sambal kemasan dari Balikpapan, Kalimantan Timur.'))">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-mamahnada.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Domine:wght@400;500;600;700&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/tailwind-config.js') }}"></script>
</head>
<body class="bg-parchment-base text-on-surface antialiased">
    @yield('content')
</body>
</html>
