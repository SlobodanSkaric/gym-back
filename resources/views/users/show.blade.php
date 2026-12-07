@extends('layouts.app')

@section('title', $user->name.' '.$user->lastname)

@section('content')
    <div class="animate-fade-up">
        <a href="{{ url()->previous() }}" class="text-sm text-mute hover:text-mist">← Nazad</a>
        <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-bold">{{ $user->name }} {{ $user->lastname }}</h1>
                <p class="mt-2 text-mute">{{ $user->email }}</p>
                <span class="mt-3 inline-flex {{ $user->status ? 'badge-active' : 'badge-inactive' }}">
                    {{ $user->status ? 'aktivan' : 'neaktivan' }}
                </span>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('users.edit', $user) }}" class="btn-ghost">Izmeni</a>
                @if($authRole === 'admin' || ($authRole === 'user' && $authUser->id === $user->id))
                    <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Deaktivirati člana?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Deaktiviraj</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="card p-6 animate-fade-up" style="animation-delay:.08s">
            <h2 class="font-display text-xl font-bold">Detalji</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4 border-b border-white/5 pb-3">
                    <dt class="text-mute">Trener</dt>
                    <dd>{{ $user->coach ? $user->coach->name.' '.$user->coach->lastname : 'Nije dodeljen' }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-white/5 pb-3">
                    <dt class="text-mute">Član od</dt>
                    <dd>{{ optional($user->created_at)->format('d.m.Y') }}</dd>
                </div>
            </dl>
        </section>

        <section class="card p-6 animate-fade-up" style="animation-delay:.12s">
            <h2 class="font-display text-xl font-bold">Programi</h2>
            <ul class="mt-4 space-y-2">
                @forelse($user->training_programs as $program)
                    <li class="rounded-xl border border-white/5 px-4 py-3 text-sm">
                        <a href="{{ route('programs.show', $program) }}" class="hover:text-lime">{{ $program->program_name }}</a>
                    </li>
                @empty
                    <li class="text-sm text-mute">Nema dodeljenih programa.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
