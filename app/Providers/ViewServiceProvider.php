<?php

namespace App\Providers;

use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register any view services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any view services.
     */
    public function boot(): void
    {
        View::composer('*', function (ViewContract $view) {
            $view->with([
                'logged_in_user' => Auth::user(),
            ]);
        });
    }
}
