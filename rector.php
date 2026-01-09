<?php

use Rector\Config\RectorConfig;
use RectorLaravel\Set\LaravelSetList;

/**
 * RectorPHP
 *
 * @see https://github.com/rectorphp/rector
 * @see https://github.com/driftingly/rector-laravel
 */
return RectorConfig::configure()
    ->withRootFiles()
    ->withParallel()
    ->withSets([LaravelSetList::LARAVEL_120])
    ->withBootstrapFiles([__DIR__.'/vendor/larastan/larastan/bootstrap.php'])
    ->withPHPStanConfigs([__DIR__.'/phpstan.neon.dist'])
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/bootstrap',
        __DIR__.'/config',
        __DIR__.'/lang',
        __DIR__.'/public',
        __DIR__.'/resources',
        __DIR__.'/routes',
        __DIR__.'/tests',
    ]);
