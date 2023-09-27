<?php

namespace App\Jobs;

use App\Models\Erp\TrackingSms;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SmsLogsJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    private $data;

    /**
     * Create a new job instance.
     *
     * @param array $data
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->onQueue(config('queue.names.activityLog'));
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            TrackingSms::query()->create($this->data);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
