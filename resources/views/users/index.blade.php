@extends('layouts.app')

@section('title', 'Članovi')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4 animate-fade-up">
        <div>
            <h1 class="font-display text-3xl font-bold">Članovi</h1>
            <p class="mt-2 text-mute">Pregled svih registrovanih članova teretane.</p>
        </div>
    </div>

    <div class="mt-8 overflow-hidden card animate-fade-up" style="animation-delay:.08s">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-white/10 text-xs uppercase tracking-wider text-mute">
                    <tr>
                        <th class="px-4 py-3 font-medium">Ime</th>
                        <th class="px-4 py-3 font-medium">Email</th>
                        <th class="px-4 py-3 font-medium">Trener</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($users as $user)
                        <tr class="hover:bg-white/[0.02]">
                            <td class="px-4 py-3 font-medium">{{ $user->name }} {{ $user->lastname }}</td>
                            <td class="px-4 py-3 text-mute">{{ $user->email }}</td>
                            <td class="px-4 py-3 text-mute">
                                {{ $user->coach ? $user->coach->name.' '.$user->coach->lastname : '—' }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="{{ $user->status ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $user->status ? 'aktivan' : 'neaktivan' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('users.show', $user) }}" class="text-lime hover:underline">Detalji</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-mute">Nema članova.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('partials.pagination', ['paginator' => $users])
@endsection
