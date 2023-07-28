<?php

namespace Module\Deposit\Console\Commands;

use Illuminate\Console\Command;
use Module\Deposit\Jobs\MigrateDataConfigJob;

class MigrateDataConfig extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate-data-config';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate data config cọc từ bảng cũ sang bảng mới';

    public function handle()
    {
        $migrateDataJob = new MigrateDataConfigJob();
        $migrateDataJob->handle();
    }
}

