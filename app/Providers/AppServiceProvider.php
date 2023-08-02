<?php

namespace App\Providers;

use App\Contracts\EcomService;
use App\Contracts\HrmService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public array $bindings = [
        EcomService::class => \App\Services\Ecom\EcomService::class,
        HrmService::class  => \App\Services\HRM\HrmService::class,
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
