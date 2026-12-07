<?php

namespace App\Http\Controllers;

use App\Models\TrainingProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TreningProgramController extends Controller
{
    public function index(): View
    {
        $programs = TrainingProgram::withCount('users')->latest('id')->paginate(12);

        return view('programs.index', compact('programs'));
    }

    public function create(): View
    {
        $this->authorize('create', TrainingProgram::class);
        return view('programs.create');
    }

    public function store(Request $request): RedirectResponse
    {
       $this->authorize('create', TrainingProgram::class);

        $data = $request->validate([
            'program_name' => ['required', 'string', 'min:2', 'max:255'],
            'trening_weight' => ['required', 'string', 'max:255'],
        ]);

        TrainingProgram::create($data);

        return redirect()
            ->route('programs.index')
            ->with('success', 'Trening program je dodat.');
    }

    public function show(TrainingProgram $program): View
    {
        $this->authorize('view', $program);

        $program->load(['users' => fn ($q) => $q->take(20)]);

        return view('programs.show', compact('program'));
    }

    public function destroy(TrainingProgram $program): RedirectResponse
    {
        $this->authorize('delete', $program);

        $program->delete();

        return redirect()
            ->route('programs.index')
            ->with('success', 'Program je obrisan.');
    }
}
