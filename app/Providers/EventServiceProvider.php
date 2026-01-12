<?php

namespace App\Providers;

use App\Models\Patient;
use App\Observers\PatientObserver;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The model observers to register.
     *
     * @var array<class-string<\Illuminate\Database\Eloquent\Model>, list<class-string>|class-string>
     */
    protected $observers = [
        Patient::class => [
            PatientObserver::class,
        ],
    ];

    /**
     * Bootstrap any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return true;
    }
}
