@extends('layouts.app')

@section('title', 'Početna')

@section('content')
    <section class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-ink-900/70 px-6 py-16 sm:px-12 sm:py-24 animate-fade-up">
        <div class="absolute inset-0 bg-hero-glow opacity-80"></div>
        <div class="relative max-w-2xl">
            <p class="mb-4 font-display text-5xl font-extrabold tracking-tight text-mist sm:text-7xl">
                Forge<span class="text-lime">Gym</span>
            </p>
            <h1 class="font-display text-2xl font-bold text-mist sm:text-3xl">
                Trening koji se meri rezultatima.
            </h1>
            <p class="mt-4 max-w-lg text-base text-mute sm:text-lg">
                Članstvo, treneri i programi na jednom mestu. Uđi, plati članarinu i kreći.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                @if($authUser)
                    <a href="{{ route('dashboard') }}" class="btn-primary">Idi na dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary">Postani član</a>
                    <a href="{{ route('login') }}" class="btn-ghost">Prijava</a>
                @endif
            </div>
        </div>
        <div class="pointer-events-none absolute -right-8 bottom-0 hidden h-64 w-64 rounded-full bg-lime/20 blur-3xl sm:block animate-fade-in" style="animation-delay:.2s"></div>
    </section>

    <section class="mt-14 animate-fade-up" style="animation-delay:.15s">
        <h2 class="font-display text-2xl font-bold">Šta dobijaš</h2>
        <p class="mt-2 max-w-xl text-mute">Jedan nalog. Tri uloge. Jasan tok od registracije do aktivne članarine.</p>

        <div class="mt-8 grid gap-4 sm:grid-cols-3">
            <article class="card p-6 transition hover:border-lime/30">
                <p class="text-3xl font-display font-bold text-lime">{{ $stats['members'] }}</p>
                <h3 class="mt-3 font-semibold">Aktivni članovi</h3>
                <p class="mt-1 text-sm text-mute">Status se aktivira uplatom članarine.</p>
            </article>
            <article class="card p-6 transition hover:border-lime/30">
                <p class="text-3xl font-display font-bold text-lime">{{ $stats['coaches'] }}</p>
                <h3 class="mt-3 font-semibold">Treneri</h3>
                <p class="mt-1 text-sm text-mute">Prati članove i programe koje vode.</p>
            </article>
            <article class="card p-6 transition hover:border-lime/30">
                <p class="text-3xl font-display font-bold text-lime">{{ $stats['programs'] }}</p>
                <h3 class="mt-3 font-semibold">Programi</h3>
                <p class="mt-1 text-sm text-mute">Gotovi trening planovi spremni za rad.</p>
            </article>
        </div>
    </section>

    @if($programs->isNotEmpty())
        <section class="mt-14 animate-fade-up" style="animation-delay:.25s">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-2xl font-bold">Programi u fokusu</h2>
                    <p class="mt-2 text-mute">Brz pregled dostupnih trening planova.</p>
                </div>
                @if($authUser)
                    <a href="{{ route('programs.index') }}" class="btn-ghost !py-2">Svi programi</a>
                @endif
            </div>
            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                @foreach($programs as $program)
                    <article class="card p-5">
                        <h3 class="font-semibold text-mist">{{ $program->program_name }}</h3>
                        <p class="mt-2 text-sm text-mute">Opterećenje: <span class="text-lime">{{ $program->trening_weight }}</span></p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endsection
