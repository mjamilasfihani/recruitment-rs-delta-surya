<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string<\Illuminate\Database\Eloquent\Model>, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Bootstrap any authentication / authorization services.
     */
    public function boot(): void
    {
        Password::defaults(function () {
            return $this->app->environment('production')
                ? Password::min(8)->mixedCase()->uncompromised()
                : Password::min(8);
        });
    }
}
