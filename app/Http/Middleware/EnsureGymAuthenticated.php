<?php

namespace App\Http\Middleware;

use App\Support\AuthActor;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureGymAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (! AuthActor::check()) {
            return redirect()->route('login');
        }

        // Gate/policies treba da vide isti guard kao AuthActor
        Auth::shouldUse(AuthActor::guard());

        return $next($request);
    }
}
