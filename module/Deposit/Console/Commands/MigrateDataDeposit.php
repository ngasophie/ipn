<?php

namespace Module\Deposit\Console\Commands;

use Illuminate\Console\Command;
use Module\Deposit\Services\DepositService;

class MigrateDataDeposit extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate-data-deposit';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate data cọc từ bảng cũ sang bảng mới';

    public function handle()
    {
        $depositService = resolve(DepositService::class);

        $depositService->handleMigrateDataDeposit();
    }
}

