@extends('layouts.app')

@section('title', $coach->name.' '.$coach->lastname)

@section('content')
    <div class="animate-fade-up">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-bold">{{ $coach->name }} {{ $coach->lastname }}</h1>
                <p class="mt-2 text-mute">{{ $coach->email }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('coaches.edit', $coach) }}" class="btn-ghost">Izmeni</a>
                @if($authRole === 'admin')
                    <form method="POST" action="{{ route('coaches.destroy', $coach) }}" onsubmit="return confirm('Deaktivirati trenera?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Deaktiviraj</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <section class="card mt-8 p-6 animate-fade-up" style="animation-delay:.08s">
        <h2 class="font-display text-xl font-bold">Članovi</h2>
        <ul class="mt-4 divide-y divide-white/5">
            @forelse($coach->users as $user)
                <li class="flex items-center justify-between py-3">
                    <div>
                        <p class="font-medium">{{ $user->name }} {{ $user->lastname }}</p>
                        <p class="text-xs text-mute">{{ $user->email }}</p>
                    </div>
                    <a href="{{ route('users.show', $user) }}" class="text-sm text-lime hover:underline">Detalji</a>
                </li>
            @empty
                <li class="py-6 text-sm text-mute">Nema dodeljenih članova.</li>
            @endforelse
        </ul>
    </section>
@endsection
