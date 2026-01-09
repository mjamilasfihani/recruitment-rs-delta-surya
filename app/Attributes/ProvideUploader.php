<?php

namespace App\Attributes;

use Attribute;
use Illuminate\Contracts\Container\Container as Application;
use Illuminate\Contracts\Container\ContextualAttribute;

#[Attribute(Attribute::TARGET_PARAMETER)]
class ProvideUploader implements ContextualAttribute
{
    /**
     * Create a new attribute instance.
     *
     * @param  array<string, class-string<\App\Contracts\MediaUploader>>  $drivers
     * @return void
     */
    public function __construct(
        public array $drivers,
    ) {
        // nothing todo...
    }

    /**
     * Resolve the configuration value.
     */
    public static function resolve(self $attribute, Application $app): mixed
    {
        return collect($attribute->drivers)->transform(fn ($driver) => $app->make($driver))->all();
    }
}
