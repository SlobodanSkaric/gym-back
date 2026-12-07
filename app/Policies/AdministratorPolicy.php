<?php

namespace App\Policies;

use App\Models\Administrator;
use App\Support\AuthActor;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Contracts\Auth\Authenticatable;

class AdministratorPolicy
{
    use HandlesAuthorization;

    public function viewAny(Authenticatable $actor): bool
    {
        return false;
    }

    public function view(Authenticatable $actor, Administrator $administrator): bool
    {
        return AuthActor::role() === 'admin'
            && AuthActor::user()?->id === $administrator->id;
    }

    public function create(Authenticatable $actor): bool
    {
        return AuthActor::checkAny('admin');
    }

    public function update(Authenticatable $actor, Administrator $administrator): bool
    {
        return AuthActor::role() === 'admin'
            && AuthActor::user()?->id === $administrator->id;
    }

    public function delete(Authenticatable $actor, Administrator $administrator): bool
    {
        return AuthActor::role() === 'admin'
            && AuthActor::user()?->id === $administrator->id;
    }
}
