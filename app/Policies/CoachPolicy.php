<?php

namespace App\Policies;

use App\Models\Coach;
use App\Support\AuthActor;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Contracts\Auth\Authenticatable;

class CoachPolicy
{
    use HandlesAuthorization;

    public function viewAny(Authenticatable $actor): bool
    {
        return AuthActor::checkAny('admin', 'coach', 'user');
    }

    public function view(Authenticatable $actor, Coach $coach): bool
    {
        if (AuthActor::checkAny('admin')) {
            return true;
        }

        return AuthActor::role() === 'coach'
            && AuthActor::user()?->id === $coach->id;
    }

    public function create(Authenticatable $actor): bool
    {
        return AuthActor::checkAny('admin');
    }

    public function update(Authenticatable $actor, Coach $coach): bool
    {
        if (AuthActor::checkAny('admin')) {
            return true;
        }

        return AuthActor::role() === 'coach'
            && AuthActor::user()?->id === $coach->id;
    }

    public function delete(Authenticatable $actor, Coach $coach): bool
    {
        return AuthActor::checkAny('admin');
    }
}
