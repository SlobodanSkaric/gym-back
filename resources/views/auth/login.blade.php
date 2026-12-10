@extends('layouts.guest')

@section('title', 'Prijava')

@section('content')
    <div class="mx-auto grid max-w-5xl items-center gap-10 lg:grid-cols-2">
        <div class="animate-slide-in">
            <p class="font-display text-4xl font-extrabold sm:text-5xl">Nazad u ritam.</p>
            <p class="mt-4 text-mute">Prijavi se kao član, trener ili administrator — isti ekran, različite uloge.</p>
            <p class="mt-4 text-mute">Prijavi se kao član, trener ili administrator — isti ekran, različite uloge. Ovo ce sw u nekom trenutku promeniti.</p>
        </div>

        <div class="card animate-fade-up p-6 sm:p-8" style="animation-delay:.1s">
            <h1 class="font-display text-2xl font-bold">Prijava</h1>
            <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="label" for="role">Uloga</label>
                    <select id="role" name="role" class="input">
                        <option value="user" @selected(old('role', 'user') === 'user')>Član</option>
                        <option value="coach" @selected(old('role') === 'coach')>Trener</option>
                        <option value="admin" @selected(old('role') === 'admin')>Administrator</option>
                    </select>
                </div>
                <div>
                    <label class="label" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" required autofocus>
                </div>
                <div>
                    <label class="label" for="password">Lozinka</label>
                    <input id="password" type="password" name="password" class="input" required>
                </div>
                <label class="flex items-center gap-2 text-sm text-mute">
                    <input type="checkbox" name="remember" value="1" class="rounded border-white/20 bg-ink-800 text-lime focus:ring-lime/40">
                    Zapamti me
                </label>
                <button type="submit" class="btn-primary w-full">Prijavi se</button>
            </form>
            <p class="mt-6 text-sm text-mute">
                Nemaš nalog?
                <a href="{{ route('register') }}" class="text-lime hover:underline">Registruj se</a>
            </p>
        </div>
    </div>
@endsection
