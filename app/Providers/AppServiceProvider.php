<?php

namespace App\Providers;

use App\Support\AuthActor;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        View::composer('*', function ($view) {
            $view->with('authRole', AuthActor::role());
            $view->with('authUser', AuthActor::user());
        });
    }
}
