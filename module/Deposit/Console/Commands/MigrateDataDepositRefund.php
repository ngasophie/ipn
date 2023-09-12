<?php

namespace Module\Deposit\Console\Commands;

use Illuminate\Console\Command;
use Module\Deposit\Services\DepositService;

class MigrateDataDepositRefund extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate-data-deposit-refund';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate data yêu cầu hoàn cọc';

    public function handle()
    {
        $depositService = resolve(DepositService::class);

        $depositService->handleMigrateDataDepositRefund();
    }
}

