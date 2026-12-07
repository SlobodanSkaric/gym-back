@extends('layouts.app')

@section('title', 'Treneri')

@section('content')
    <div class="animate-fade-up">
        <h1 class="font-display text-3xl font-bold">Treneri</h1>
        <p class="mt-2 text-mute">Tim koji vodi članove kroz programe.</p>
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($coaches as $index => $coach)
            <article class="card p-5 transition hover:border-lime/30 animate-fade-up" style="animation-delay:{{ $index * 0.05 }}s">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="font-semibold">{{ $coach->name }} {{ $coach->lastname }}</h2>
                        <p class="mt-1 text-sm text-mute">{{ $coach->email }}</p>
                    </div>
                    <span class="{{ ($coach->status ?? 1) ? 'badge-active' : 'badge-inactive' }}">
                        {{ ($coach->status ?? 1) ? 'aktivan' : 'neaktivan' }}
                    </span>
                </div>
                <p class="mt-4 text-sm text-mute">{{ $coach->users_count }} članova</p>
                @if(in_array($authRole, ['admin', 'coach'], true))
                    <a href="{{ route('coaches.show', $coach) }}" class="btn-ghost mt-4 w-full !py-2">Profil</a>
                @endif
            </article>
        @empty
            <p class="text-mute">Nema trenera.</p>
        @endforelse
    </div>

    @include('partials.pagination', ['paginator' => $coaches])
@endsection
