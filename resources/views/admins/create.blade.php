@extends('layouts.app')

@section('title', 'Novi admin')

@section('content')
    <div class="mx-auto max-w-2xl animate-fade-up">
        <h1 class="font-display text-3xl font-bold">Novi administrator</h1>
        <form method="POST" action="{{ route('admins.store') }}" class="card mt-8 space-y-4 p-6 sm:p-8">
            @csrf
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
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Kreiraj</button>
                <a href="{{ route('admins.show', $authUser) }}" class="btn-ghost">Otkaži</a>
            </div>
        </form>
    </div>
@endsection
