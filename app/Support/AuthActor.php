<?php

namespace App\Support;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;

class AuthActor
{
    public const GUARDS = ['admin', 'coach', 'web'];

    public static function role(): ?string
    {
        if (Auth::guard('admin')->check()) {
            return 'admin';
        }

        if (Auth::guard('coach')->check()) {
            return 'coach';
        }

        if (Auth::guard('web')->check()) {
            return 'user';
        }

        return null;
    }

    public static function guard(): ?string
    {
        foreach (self::GUARDS as $guard) {
            if (Auth::guard($guard)->check()) {
                return $guard;
            }
        }

        return null;
    }

    public static function user(): ?Authenticatable
    {
        foreach (self::GUARDS as $guard) {
            $user = Auth::guard($guard)->user();
            if ($user) {
                return $user;
            }
        }

        return null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function checkAny(string ...$roles): bool
    {
        $role = self::role();

        return $role !== null && in_array($role, $roles, true);
    }

    public static function logout(): void
    {
        foreach (self::GUARDS as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
}
