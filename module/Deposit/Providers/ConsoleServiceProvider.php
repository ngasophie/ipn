<?php

namespace Module\Deposit\Providers;

use Illuminate\Support\ServiceProvider;
use Module\Deposit\Console\Commands\MigrateDataConfig;
use Module\Deposit\Console\Commands\MigrateDataDeposit;
use Module\Deposit\Console\Commands\MigrateDataDepositHistory;
use Module\Deposit\Console\Commands\MigrateDataDepositRefund;

class ConsoleServiceProvider extends ServiceProvider
{
    /**
     * The console commands.
     *
     * @var array
     */
    protected $commands = [
        MigrateDataConfig::class,
        MigrateDataDeposit::class,
        MigrateDataDepositHistory::class,
        MigrateDataDepositRefund::class
    ];

    /**
     * Register the commands for the module.
     */
    public function register()
    {
        $this->commands($this->commands);
    }
}
