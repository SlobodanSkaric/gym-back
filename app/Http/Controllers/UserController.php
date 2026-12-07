<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Models\User;
use App\Support\AuthActor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        $query = User::with('coach')->latest();

        if (AuthActor::role() === 'coach') {
            $query->where('coach_id', AuthActor::user()->id);
        }

        $users = $query->paginate(12);

        return view('users.index', compact('users'));
    }

    public function show(User $user): View
    {
        $this->authorize('view', $user);

        $user->load(['coach', 'training_programs']);

        return view('users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        $coaches = Coach::orderBy('name')->get();

        return view('users.edit', compact('user', 'coaches'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'lastname' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'coach_id' => ['nullable', 'exists:coach,id'],
            'status' => ['nullable', 'integer', 'in:0,1'],
        ]);

        if (! empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        if (! AuthActor::checkAny('admin')) {
            unset($data['coach_id']);
        }

        if (! AuthActor::checkAny('admin', 'coach')) {
            unset($data['status']);
        }

        $user->update($data);

        return redirect()
            ->route('users.show', $user)
            ->with('success', 'Profil je ažuriran.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        $user->update(['status' => 0]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Član je deaktiviran.');
    }
}
