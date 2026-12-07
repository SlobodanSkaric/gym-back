@extends('layouts.app')

@section('title', 'Izmena admina')

@section('content')
    <div class="mx-auto max-w-2xl animate-fade-up">
        <h1 class="font-display text-3xl font-bold">Izmena admina</h1>
        <form method="POST" action="{{ route('admins.update', $admin) }}" class="card mt-8 space-y-4 p-6 sm:p-8">
            @csrf
            @method('PUT')
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="name">Ime</label>
                    <input id="name" name="name" value="{{ old('name', $admin->name) }}" class="input" required>
                </div>
                <div>
                    <label class="label" for="lastname">Prezime</label>
                    <input id="lastname" name="lastname" value="{{ old('lastname', $admin->lastname) }}" class="input" required>
                </div>
            </div>
            <div>
                <label class="label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $admin->email) }}" class="input" required>
            </div>
            <div>
                <label class="label" for="password">Nova lozinka (opciono)</label>
                <input id="password" type="password" name="password" class="input">
            </div>
            <div>
                <label class="label" for="password_confirmation">Potvrda lozinke</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Sačuvaj</button>
                <a href="{{ route('admins.show', $admin) }}" class="btn-ghost">Otkaži</a>
            </div>
        </form>
    </div>
@endsection
