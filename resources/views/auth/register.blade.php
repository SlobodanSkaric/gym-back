@extends('layouts.guest')

@section('title', 'Registracija')

@section('content')
    <div class="mx-auto grid max-w-5xl items-center gap-10 lg:grid-cols-2">
        <div class="animate-slide-in">
            <p class="font-display text-4xl font-extrabold sm:text-5xl">Prvi korak ka formi.</p>
            <p class="mt-4 text-mute">Registruj se kao član ili trener. Admin nalozi se kreiraju iz panela.</p>
        </div>

        <div class="card animate-fade-up p-6 sm:p-8" style="animation-delay:.1s">
            <h1 class="font-display text-2xl font-bold">Registracija</h1>
            <form method="POST" action="{{ route('register.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="label" for="role">Tip naloga</label>
                    <select id="role" name="role" class="input">
                        <option value="user" @selected(old('role', 'user') === 'user')>Član</option>
                        <option value="coach" @selected(old('role') === 'coach')>Trener</option>
                    </select>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="name">Ime</label>
                        <input id="name" name="name" value="{{ old('name') }}" class="input" required>
                    </div>
                    <div>
                        <label class="label" for="lastname">Prezime</label>
                        <input id="lastname" name="lastname" value="{{ old('lastname') }}" class="input" required>
                    </div>
                </div>
                <div>
                    <label class="label" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="input" required>
                </div>
                <div>
                    <label class="label" for="password">Lozinka</label>
                    <input id="password" type="password" name="password" class="input" required>
                </div>
                <div>
                    <label class="label" for="password_confirmation">Potvrda lozinke</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="input" required>
                </div>
                <button type="submit" class="btn-primary w-full">Kreiraj nalog</button>
            </form>
            <p class="mt-6 text-sm text-mute">
                Već imaš nalog?
                <a href="{{ route('login') }}" class="text-lime hover:underline">Prijavi se</a>
            </p>
        </div>
    </div>
@endsection
