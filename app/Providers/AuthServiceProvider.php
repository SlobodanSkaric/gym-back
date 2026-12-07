<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Contracts\LoginRequestInterface;
use App\Http\Requests\User\UserLoginRequest;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        \App\Models\User::class => \App\Policies\UserPolicy::class,
        \App\Models\Coach::class => \App\Policies\CoachPolicy::class,
        \App\Models\Administrator::class => \App\Policies\AdministratorPolicy::class,
        \App\Models\TrainingProgram::class => \App\Policies\TreningProgramPolicy::class,
        \App\Models\Payment::class => \App\Policies\PaymentPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();
        $this->app->bind(LoginRequestInterface::class, UserLoginRequest::class);
        //$this->app->bind(LoginRequestInterface::class, AdminLoginRequest::class);
        //$this->app->bind(LoginRequestInterface::class, CoachLoginRequest::class);
        //
    }
}
