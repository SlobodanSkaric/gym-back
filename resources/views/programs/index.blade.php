@extends('layouts.app')

@section('title', 'Programi')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4 animate-fade-up">
        <div>
            <h1 class="font-display text-3xl font-bold">Trening programi</h1>
            <p class="mt-2 text-mute">Planovi spremni za članove i trenere.</p>
        </div>
        @if(in_array($authRole, ['admin', 'coach'], true))
            <a href="{{ route('programs.create') }}" class="btn-primary">Novi program</a>
        @endif
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($programs as $index => $program)
            <article class="card p-5 transition hover:border-lime/30 animate-fade-up" style="animation-delay:{{ $index * 0.04 }}s">
                <h2 class="font-semibold">{{ $program->program_name }}</h2>
                <p class="mt-2 text-sm text-mute">Opterećenje: <span class="text-lime">{{ $program->trening_weight }}</span></p>
                <p class="mt-1 text-xs text-mute">{{ $program->users_count }} članova</p>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('programs.show', $program) }}" class="btn-ghost !py-2 flex-1">Detalji</a>
                    @if($authRole === 'admin')
                        <form method="POST" action="{{ route('programs.destroy', $program) }}" onsubmit="return confirm('Obrisati program?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger !py-2 !px-3">×</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <p class="text-mute">Nema programa.</p>
        @endforelse
    </div>

    @include('partials.pagination', ['paginator' => $programs])
@endsection
