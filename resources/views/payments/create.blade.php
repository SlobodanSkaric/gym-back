@extends('layouts.app')

@section('title', 'Članarina')

@section('content')
    <div class="mx-auto max-w-xl animate-fade-up">
        <h1 class="font-display text-3xl font-bold">Aktivacija članarine</h1>
        <p class="mt-2 text-mute">Evidentiraj uplatu da bi nalog postao aktivan.</p>

        <form method="POST" action="{{ route('payments.store') }}" class="card mt-8 space-y-4 p-6 sm:p-8">
            @csrf
            <div class="rounded-xl border border-white/10 bg-ink-700/40 px-4 py-3 text-sm">
                <p class="text-mute">Član</p>
                <p class="mt-1 font-semibold">{{ $user->name }} {{ $user->lastname }}</p>
            </div>
            <div>
                <label class="label" for="count">Iznos uplate</label>
                <input id="count" type="number" min="1" name="count" value="{{ old('count', 3000) }}" class="input" required>
                <p class="mt-1 text-xs text-mute">Unesi iznos u RSD (demo evidencija).</p>
            </div>
            <button type="submit" class="btn-primary w-full">Potvrdi uplatu</button>
        </form>
    </div>
@endsection
