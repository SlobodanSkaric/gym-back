<?php

namespace App\Http\Controllers;

use App\Models\Administrator;
use App\Support\AuthActor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminstratorController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('admins.show', AuthActor::user());
    }

    public function show(Administrator $admin): View
    {
        $this->authorize('view', $admin);

        return view('admins.show', compact('admin'));
    }

    public function create(): View
    {
        $this->authorize('create', Administrator::class);

        return view('admins.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Administrator::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'lastname' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'unique:admistrator,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Administrator::create([
            'name' => $data['name'],
            'lastname' => $data['lastname'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'status' => 1,
        ]);

        return redirect()
            ->route('admins.show', AuthActor::user())
            ->with('success', 'Administrator je kreiran.');
    }

    public function edit(Administrator $admin): View
    {
        $this->authorize('update', $admin);

        return view('admins.edit', compact('admin'));
    }

    public function update(Request $request, Administrator $admin): RedirectResponse
    {
        $this->authorize('update', $admin);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'lastname' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'unique:admistrator,email,' . $admin->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (! empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $admin->update($data);

        return redirect()
            ->route('admins.show', $admin)
            ->with('success', 'Profil admina je ažuriran.');
    }

    public function destroy(Administrator $admin): RedirectResponse
    {
        $this->authorize('delete', $admin);

        $admin->update(['status' => 0]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Admin nalog je deaktiviran.');
    }
}
