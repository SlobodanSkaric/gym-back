<?php

namespace App\Policies;

use App\Models\User;
use App\Support\AuthActor;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Contracts\Auth\Authenticatable;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(Authenticatable $actor): bool
    {
        return AuthActor::checkAny('admin', 'coach');
    }

    public function view(Authenticatable $actor, User $model): bool
    {
        if (AuthActor::checkAny('admin')) {
            return true;
        }

        if (AuthActor::role() === 'coach') {
            return (int) $model->coach_id === (int) AuthActor::user()?->id;
        }

        return AuthActor::role() === 'user'
            && AuthActor::user()?->id === $model->id;
    }

    public function create(Authenticatable $actor): bool
    {
        return AuthActor::checkAny('admin', 'coach');
    }

    public function update(Authenticatable $actor, User $model): bool
    {
        if (AuthActor::checkAny('admin')) {
            return true;
        }

        if (AuthActor::role() === 'coach') {
            return (int) $model->coach_id === (int) AuthActor::user()?->id;
        }

        return AuthActor::role() === 'user'
            && AuthActor::user()?->id === $model->id;
    }

    public function delete(Authenticatable $actor, User $model): bool
    {
        return AuthActor::checkAny('admin');
    }
}
