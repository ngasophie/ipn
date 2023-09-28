<?php


namespace Module\Deposit\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Module\Deposit\Services\DepositService;

class MigrateDataDepositHistoryJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    private $data;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
        $this->onQueue(config('queue.names.deposit'));
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $depositService = resolve(DepositService::class);
        $depositService->migrateDataDepositHistory($this->data['page'], $this->data['limit']);

        Log::info('End job migrate data deposit config');
    }
}
