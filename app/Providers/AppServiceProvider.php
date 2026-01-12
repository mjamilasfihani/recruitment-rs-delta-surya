<?php

namespace App\Providers;

use App\Contracts\UploadServiceContract;
use App\Services\UploadService;
use App\ThirdParties\RsDeltaSurya\ApiConnector;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UploadServiceContract::class, UploadService::class);

        $this->app->bind(ApiConnector::class, function () {
            return new ApiConnector(Http::baseUrl(config()->string('services.rs-delta-surya.url')));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Collection::macro('lookup', function (string $name, string|iterable $keyword) {
            return $this->filter(fn ($item) => Str::contains($item[$name], $keyword, ignoreCase: true));
        });
    }
}
