@extends('layouts.app')

@section('title', 'Admin profil')

@section('content')
    <div class="animate-fade-up">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-bold">{{ $admin->name }} {{ $admin->lastname }}</h1>
                <p class="mt-2 text-mute">{{ $admin->email }}</p>
                <span class="mt-3 inline-flex {{ $admin->status ? 'badge-active' : 'badge-inactive' }}">
                    {{ $admin->status ? 'aktivan' : 'neaktivan' }}
                </span>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admins.edit', $admin) }}" class="btn-ghost">Izmeni</a>
                <form method="POST" action="{{ route('admins.destroy', $admin) }}" onsubmit="return confirm('Deaktivirati nalog?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">Deaktiviraj</button>
                </form>
            </div>
        </div>
    </div>
@endsection
