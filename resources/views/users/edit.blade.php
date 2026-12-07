@extends('layouts.app')

@section('title', 'Izmena člana')

@section('content')
    <div class="mx-auto max-w-2xl animate-fade-up">
        <h1 class="font-display text-3xl font-bold">Izmena profila</h1>
        <p class="mt-2 text-mute">{{ $user->name }} {{ $user->lastname }}</p>

        <form method="POST" action="{{ route('users.update', $user) }}" class="card mt-8 space-y-4 p-6 sm:p-8">
            @csrf
            @method('PUT')
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="name">Ime</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" class="input" required>
                </div>
                <div>
                    <label class="label" for="lastname">Prezime</label>
                    <input id="lastname" name="lastname" value="{{ old('lastname', $user->lastname) }}" class="input" required>
                </div>
            </div>
            <div>
                <label class="label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="input" required>
            </div>
            @if($authRole === 'admin')
                <div>
                    <label class="label" for="coach_id">Trener</label>
                    <select id="coach_id" name="coach_id" class="input">
                        <option value="">Bez trenera</option>
                        @foreach($coaches as $coach)
                            <option value="{{ $coach->id }}" @selected(old('coach_id', $user->coach_id) == $coach->id)>
                                {{ $coach->name }} {{ $coach->lastname }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            @if(in_array($authRole, ['admin', 'coach'], true))
                <div>
                    <label class="label" for="status">Status</label>
                    <select id="status" name="status" class="input">
                        <option value="1" @selected(old('status', $user->status) == 1)>Aktivan</option>
                        <option value="0" @selected(old('status', $user->status) == 0)>Neaktivan</option>
                    </select>
                </div>
            @endif
            <div>
                <label class="label" for="password">Nova lozinka (opciono)</label>
                <input id="password" type="password" name="password" class="input">
            </div>
            <div>
                <label class="label" for="password_confirmation">Potvrda lozinke</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input">
            </div>
            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="btn-primary">Sačuvaj</button>
                <a href="{{ route('users.show', $user) }}" class="btn-ghost">Otkaži</a>
            </div>
        </form>
    </div>
@endsection
