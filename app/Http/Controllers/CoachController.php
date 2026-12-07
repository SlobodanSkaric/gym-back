<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Support\AuthActor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CoachController extends Controller
{
    public function index(): View
    {
        $coaches = Coach::withCount('users')->latest()->paginate(12);

        return view('coaches.index', compact('coaches'));
    }

    public function show(Coach $coach): View
    {
        $this->authorize('view', $coach);

        $coach->load(['users' => fn ($q) => $q->latest()->take(20)]);

        return view('coaches.show', compact('coach'));
    }

    public function edit(Coach $coach): View
    {
        $this->authorize('update', $coach);

        return view('coaches.edit', compact('coach'));
    }

    public function update(Request $request, Coach $coach): RedirectResponse
    {
       $this->authorize('update', $coach);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'lastname' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'unique:coach,email,' . $coach->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'status' => ['nullable', 'integer', 'in:0,1'],
        ]);

        if (! empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        if (! AuthActor::checkAny('admin')) {
            unset($data['status']);
        }

        $coach->update($data);

        return redirect()
            ->route('coaches.show', $coach)
            ->with('success', 'Profil trenera je ažuriran.');
    }

    public function destroy(Coach $coach): RedirectResponse
    {
       $this->authorize('delete', $coach);

        $coach->update(['status' => 0]);

        return redirect()
            ->route('coaches.index')
            ->with('success', 'Trener je deaktiviran.');
    }   
}
