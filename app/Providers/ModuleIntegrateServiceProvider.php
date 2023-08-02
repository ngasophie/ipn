<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ModuleIntegrateServiceProvider extends ServiceProvider
{
    /**
     * All the container bindings that should be registered.
     */
    public array $bindings = [
    ];

    /**
     * All the container singletons that should be registered.
     */
    public array $singletons = [
        \App\Contracts\ErpUserService::class => \App\Services\ErpUser\ErpUserService::class,
    ];

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
    }
}
