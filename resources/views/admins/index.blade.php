@extends('layouts.app')

@section('title', 'Admini')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4 animate-fade-up">
        <div>
            <h1 class="font-display text-3xl font-bold">Administratori</h1>
            <p class="mt-2 text-mute">Upravljanje admin nalozima.</p>
        </div>
        <a href="{{ route('admins.create') }}" class="btn-primary">Novi admin</a>
    </div>

    <div class="mt-8 overflow-hidden card animate-fade-up" style="animation-delay:.08s">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-white/10 text-xs uppercase tracking-wider text-mute">
                    <tr>
                        <th class="px-4 py-3 font-medium">Ime</th>
                        <th class="px-4 py-3 font-medium">Email</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($admins as $admin)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $admin->name }} {{ $admin->lastname }}</td>
                            <td class="px-4 py-3 text-mute">{{ $admin->email }}</td>
                            <td class="px-4 py-3">
                                <span class="{{ $admin->status ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $admin->status ? 'aktivan' : 'neaktivan' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admins.show', $admin) }}" class="text-lime hover:underline">Profil</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-mute">Nema admina.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('partials.pagination', ['paginator' => $admins])
@endsection
