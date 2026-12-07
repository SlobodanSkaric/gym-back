@extends('layouts.app')

@section('title', 'Novi program')

@section('content')
    <div class="mx-auto max-w-2xl animate-fade-up">
        <h1 class="font-display text-3xl font-bold">Novi trening program</h1>
        <form method="POST" action="{{ route('programs.store') }}" class="card mt-8 space-y-4 p-6 sm:p-8">
            @csrf
            <div>
                <label class="label" for="program_name">Naziv programa</label>
                <input id="program_name" name="program_name" value="{{ old('program_name') }}" class="input" required>
            </div>
            <div>
                <label class="label" for="trening_weight">Opterećenje / nivo</label>
                <input id="trening_weight" name="trening_weight" value="{{ old('trening_weight') }}" class="input" placeholder="npr. Intermediate / 60kg" required>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Sačuvaj</button>
                <a href="{{ route('programs.index') }}" class="btn-ghost">Otkaži</a>
            </div>
        </form>
    </div>
@endsection
