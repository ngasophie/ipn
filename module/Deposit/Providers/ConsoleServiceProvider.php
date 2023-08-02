<?php

namespace Module\Deposit\Providers;

use Illuminate\Support\ServiceProvider;
use Module\Deposit\Console\Commands\MigrateDataConfig;

class ConsoleServiceProvider extends ServiceProvider
{
    /**
     * The console commands.
     *
     * @var array
     */
    protected $commands = [
        MigrateDataConfig::class,
    ];

    /**
     * Register the commands for the module.
     */
    public function register()
    {
        $this->commands($this->commands);
    }
}
