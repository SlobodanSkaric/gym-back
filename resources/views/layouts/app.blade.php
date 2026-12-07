<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ForgeGym') — ForgeGym</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ink-950 text-mist">
    <div class="pointer-events-none fixed inset-0 -z-10 bg-hero-glow"></div>
    <div class="pointer-events-none fixed inset-0 -z-10 bg-grid-fade bg-[size:48px_48px] opacity-40"></div>

    @include('partials.nav')
    @include('partials.flash')

    <main class="mx-auto w-full max-w-6xl px-4 pb-16 pt-8 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    <footer class="border-t border-white/5 py-8 text-center text-xs text-mute">
        ForgeGym · trening, članstvo, treneri
    </footer>
</body>
</html>
