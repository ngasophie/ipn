<?php

namespace Module\Deposit\Providers;

use Illuminate\Support\ServiceProvider;
use Module\Common\Console\Commands\AddressConsumerCommand;
use Module\Common\Console\Commands\EmpDepartmentConsumerCommand;
use Module\Common\Console\Commands\EmpPositionConsumerCommand;
use Module\Common\Console\Commands\EmpProfileConsumerCommand;
use Module\Common\Console\Commands\MasterProfileConsumerCommand;
use Module\Common\Console\Commands\StationConsumerCommand;
use Module\Common\Console\Commands\UserConsumerCommand;
use Module\Common\Console\Commands\UserWorkTypeConsumerCommand;
use Module\Common\Console\Commands\WorkTypeConsumerCommand;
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
        MigrateDataDepositRefund::class,
        AddressConsumerCommand::class,
        EmpDepartmentConsumerCommand::class,
        EmpPositionConsumerCommand::class,
        EmpProfileConsumerCommand::class,
        MasterProfileConsumerCommand::class,
        StationConsumerCommand::class,
        UserConsumerCommand::class,
        UserWorkTypeConsumerCommand::class,
        WorkTypeConsumerCommand::class,
    ];

    /**
     * Register the commands for the module.
     */
    public function register()
    {
        $this->commands($this->commands);
    }
}
