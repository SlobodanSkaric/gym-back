<?php

namespace App\Policies;

use App\Models\TrainingProgram;
use App\Support\AuthActor;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Contracts\Auth\Authenticatable;

class TreningProgramPolicy
{
    use HandlesAuthorization;

    public function viewAny(Authenticatable $actor): bool
    {
        return AuthActor::checkAny('admin', 'coach', 'user');
    }

    public function view(Authenticatable $actor, TrainingProgram $trainingProgram): bool
    {
        return AuthActor::checkAny('admin', 'coach', 'user');
    }

    public function create(Authenticatable $actor): bool
    {
        return AuthActor::checkAny('admin', 'coach');
    }

    public function update(Authenticatable $actor, TrainingProgram $trainingProgram): bool
    {
        return AuthActor::checkAny('admin', 'coach');
    }

    public function delete(Authenticatable $actor, TrainingProgram $trainingProgram): bool
    {
        return AuthActor::checkAny('admin', 'coach');
    }
}
