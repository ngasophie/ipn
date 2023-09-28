<?php


namespace Module\Deposit\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Module\Deposit\Services\DepositHrmService;

class UpdateDataDepositHrmJob implements ShouldQueue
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
        $depositService = resolve(DepositHrmService::class);
        $depositService->updateDataDepositHrmJob($this->data);

        Log::info('End job update data deposit');
    }
}
