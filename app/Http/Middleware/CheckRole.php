<?php

namespace App\Http\Middleware;

use App\Support\AuthActor;
use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (! AuthActor::checkAny(...$roles)) {
            abort(403, 'Nemate dozvolu za ovu akciju.');
        }

        return $next($request);
    }
}
