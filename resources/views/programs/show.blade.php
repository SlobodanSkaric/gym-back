@extends('layouts.app')

@section('title', $program->program_name)

@section('content')
    <div class="animate-fade-up">
        <h1 class="font-display text-3xl font-bold">{{ $program->program_name }}</h1>
        <p class="mt-2 text-mute">Opterećenje: <span class="text-lime">{{ $program->trening_weight }}</span></p>
    </div>

    <section class="card mt-8 p-6 animate-fade-up" style="animation-delay:.08s">
        <h2 class="font-display text-xl font-bold">Članovi na programu</h2>
        <ul class="mt-4 divide-y divide-white/5">
            @forelse($program->users as $user)
                <li class="flex items-center justify-between py-3">
                    <span>{{ $user->name }} {{ $user->lastname }}</span>
                    @if(in_array($authRole, ['admin', 'coach'], true))
                        <a href="{{ route('users.show', $user) }}" class="text-sm text-lime hover:underline">Profil</a>
                    @endif
                </li>
            @empty
                <li class="py-6 text-sm text-mute">Niko još nije na ovom programu.</li>
            @endforelse
        </ul>
    </section>
@endsection
