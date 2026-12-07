<?php

namespace App\Http\Controllers;

use App\Models\Administrator;
use App\Models\Coach;
use App\Models\Payment;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Support\AuthActor;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:user,admin,coach'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $remember = (bool) ($credentials['remember'] ?? false);
        $role = $credentials['role'];
        unset($credentials['role'], $credentials['remember']);

        $guard = match ($role) {
            'admin' => 'admin',
            'coach' => 'coach',
            default => 'web',
        };

        if (! Auth::guard($guard)->attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'role'))
                ->withErrors(['email' => 'Pogrešan email ili lozinka.']);
        }

        $request->session()->regenerate();

        if ($role === 'user') {
            $this->expireMembershipIfNeeded(Auth::guard('web')->user());
        }

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'lastname' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:user,coach'],
        ]);

        if ($data['role'] === 'user') {
            $request->validate(['email' => ['unique:users,email']]);

            $user = User::create([
                'name' => $data['name'],
                'lastname' => $data['lastname'],
                'email' => $data['email'],
                'password' => bcrypt($data['password']),
                'status' => 0,
            ]);

            Auth::guard('web')->login($user);
        } else {
            $request->validate(['email' => ['unique:coach,email']]);

            $coach = Coach::create([
                'name' => $data['name'],
                'lastname' => $data['lastname'],
                'email' => $data['email'],
                'password' => bcrypt($data['password']),
                'status' => 1,
            ]);

            Auth::guard('coach')->login($coach);
        }

        $request->session()->regenerate();

        return redirect(RouteServiceProvider::HOME)
            ->with('success', 'Nalog je uspešno kreiran.');
    }

    public function logout(Request $request): RedirectResponse
    {
        AuthActor::logout();

        return redirect()->route('home')->with('success', 'Uspešno ste se odjavili.');
    }

    private function expireMembershipIfNeeded(User $user): void
    {
        $payment = Payment::where('user_id', $user->id)->orderByDesc('payment_at')->first();

        if (! $payment) {
            return;
        }

        $expiresAt = Carbon::parse($payment->payment_at)->addDays(30);

        if (Carbon::now()->gt($expiresAt)) {
            $user->update(['status' => 0]);
        }
    }
}
