<?php

namespace App\Policies;

use App\Models\Payment;
use App\Support\AuthActor;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Contracts\Auth\Authenticatable;

class PaymentPolicy
{
    use HandlesAuthorization;

    public function create(Authenticatable $actor): bool
    {
        return AuthActor::checkAny('user');
    }

    public function view(Authenticatable $actor, Payment $payment): bool
    {
        if (AuthActor::checkAny('admin')) {
            return true;
        }

        return AuthActor::role() === 'user'
            && AuthActor::user()?->id === $payment->user_id;
    }

    public function update(Authenticatable $actor, Payment $payment): bool
    {
        return AuthActor::checkAny('admin');
    }

    public function delete(Authenticatable $actor, Payment $payment): bool
    {
        return AuthActor::checkAny('admin');
    }
}
