<?php

namespace App\Http\Middleware;

use App\Support\AuthActor;
use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function authenticate($request, array $guards)
    {
        if (empty($guards)) {
            if (AuthActor::check()) {
                return;
            }

            $this->unauthenticated($request, ['web', 'admin', 'coach']);
        }

        parent::authenticate($request, $guards);
    }

    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return route('login');
        }
    }
}
