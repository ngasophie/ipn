<?php

namespace App\Jobs;

use App\Models\Erp\AdminLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ActivityLogsJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * @var array
     */
    protected $adminLogInfo;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($adminLogInfo)
    {
        $this->onQueue(config('queue.names.activityLog'));
        $this->adminLogInfo = $adminLogInfo;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            AdminLog::query()->create($this->adminLogInfo);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
