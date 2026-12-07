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
    <div class="pointer-events-none fixed inset-0 -z-10 bg-grid-fade bg-[size:48px_48px] opacity-30"></div>

    <header class="mx-auto flex max-w-6xl items-center justify-between px-4 py-6 sm:px-6">
        <a href="{{ route('home') }}" class="font-display text-2xl font-extrabold tracking-tight text-mist">
            Forge<span class="text-lime">Gym</span>
        </a>
        <div class="flex items-center gap-3 text-sm">
            <a href="{{ route('login') }}" class="text-mute hover:text-mist">Prijava</a>
            <a href="{{ route('register') }}" class="btn-primary !py-2 !px-4">Registracija</a>
        </div>
    </header>

    @include('partials.flash')

    <main class="mx-auto w-full max-w-6xl px-4 pb-16 pt-4 sm:px-6">
        @yield('content')
    </main>
</body>
</html>
