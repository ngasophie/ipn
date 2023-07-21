<?php


namespace Module\Deposit\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Module\Deposit\Services\DepositConfigService;
use Module\Recruitment\Repositories\CandidateRepository;

class MigrateDataConfigJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->onQueue(config('queue.names.deposit'));
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $depositConfigService = resolve(DepositConfigService::class);
        $depositConfigService->migrateDataConfigByDepartment();

        Log::info('End job migrate data deposit config');
    }
}
