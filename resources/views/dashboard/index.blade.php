@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="animate-fade-up">
        <p class="text-sm uppercase tracking-[0.2em] text-mute">{{ $role }}</p>
        <h1 class="mt-2 font-display text-3xl font-bold sm:text-4xl">
            Zdravo, {{ $actor->name }}.
        </h1>
        <p class="mt-2 text-mute">Pregled teretane i tvog naloga.</p>
    </div>

    @if($role === 'user' && !($actor->status ?? false))
        <div class="mt-6 card border-lime/30 bg-lime/5 p-5 animate-fade-up" style="animation-delay:.05s">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-semibold text-lime">Članarina nije aktivna</h2>
                    <p class="mt-1 text-sm text-mute">Uplati članarinu da otključaš pun pristup.</p>
                </div>
                <a href="{{ route('payments.create') }}" class="btn-primary">Aktiviraj članarinu</a>
            </div>
        </div>
    @endif

    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 animate-fade-up" style="animation-delay:.1s">
        <div class="card p-5">
            <p class="text-xs uppercase tracking-wider text-mute">Članovi</p>
            <p class="mt-2 font-display text-3xl font-bold text-lime">{{ $stats['users'] }}</p>
            <p class="mt-1 text-sm text-mute">{{ $stats['active_users'] }} aktivnih</p>
        </div>
        <div class="card p-5">
            <p class="text-xs uppercase tracking-wider text-mute">Treneri</p>
            <p class="mt-2 font-display text-3xl font-bold text-lime">{{ $stats['coaches'] }}</p>
        </div>
        <div class="card p-5">
            <p class="text-xs uppercase tracking-wider text-mute">Programi</p>
            <p class="mt-2 font-display text-3xl font-bold text-lime">{{ $stats['programs'] }}</p>
        </div>
    </div>

    <div class="mt-10 grid gap-6 lg:grid-cols-2">
        @if(in_array($role, ['admin', 'coach'], true))
            <section class="card p-6 animate-fade-up" style="animation-delay:.15s">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-xl font-bold">
                        {{ $role === 'coach' ? 'Moji članovi' : 'Nedavni članovi' }}
                    </h2>
                    <a href="{{ route('users.index') }}" class="text-sm text-lime hover:underline">Svi</a>
                </div>
                <ul class="mt-4 divide-y divide-white/5">
                    @forelse($recentUsers as $user)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <div>
                                <p class="font-medium">{{ $user->name }} {{ $user->lastname }}</p>
                                <p class="text-xs text-mute">{{ $user->email }}</p>
                            </div>
                            <span class="{{ $user->status ? 'badge-active' : 'badge-inactive' }}">
                                {{ $user->status ? 'aktivan' : 'neaktivan' }}
                            </span>
                        </li>
                    @empty
                        <li class="py-6 text-sm text-mute">Još nema članova.</li>
                    @endforelse
                </ul>
            </section>
        @endif

        <section class="card p-6 animate-fade-up" style="animation-delay:.2s">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-bold">Programi</h2>
                <a href="{{ route('programs.index') }}" class="text-sm text-lime hover:underline">Svi</a>
            </div>
            <ul class="mt-4 space-y-3">
                @forelse($programs as $program)
                    <li class="rounded-xl border border-white/5 bg-ink-700/40 px-4 py-3">
                        <p class="font-medium">{{ $program->program_name }}</p>
                        <p class="text-xs text-mute">Opterećenje: {{ $program->trening_weight }}</p>
                    </li>
                @empty
                    <li class="py-6 text-sm text-mute">Nema programa.</li>
                @endforelse
            </ul>
            @if(in_array($role, ['admin', 'coach'], true))
                <a href="{{ route('programs.create') }}" class="btn-ghost mt-4 w-full">Dodaj program</a>
            @endif
        </section>
    </div>

    <div class="mt-8 flex flex-wrap gap-3 animate-fade-up" style="animation-delay:.25s">
        @if($role === 'user')
            <a href="{{ route('users.show', $actor) }}" class="btn-ghost">Moj profil</a>
        @elseif($role === 'coach')
            <a href="{{ route('coaches.show', $actor) }}" class="btn-ghost">Moj profil</a>
        @elseif($role === 'admin')
            <a href="{{ route('admins.show', $actor) }}" class="btn-ghost">Moj profil</a>
            <a href="{{ route('admins.create') }}" class="btn-primary">Novi admin</a>
        @endif
    </div>
@endsection
