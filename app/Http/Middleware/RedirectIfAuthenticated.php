<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use App\Support\AuthActor;
use Closure;
use Illuminate\Http\Request;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        if (AuthActor::check()) {
            return redirect(RouteServiceProvider::HOME);
        }

        return $next($request);
    }
}
