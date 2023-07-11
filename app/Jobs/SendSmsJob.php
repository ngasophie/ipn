<?php

namespace App\Jobs;

use App\Support\GnotifyHelper;
use App\Support\SmsLogHelper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendSmsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * @var array
     */
    protected $data;

    protected $phone;

    protected $content;

    /**
     * The number of seconds after which the job's unique lock will be released.
     */
    public int $uniqueFor = 60;

    /**
     * The unique ID of the job.
     */
    public function uniqueId(): string
    {
        return (string) $this->phone;
    }

    public function __construct($phone, string $content, array $data)
    {
        $this->onQueue(config('queue.names.notify'));
        $this->phone   = $phone;
        $this->content = $content;
        $this->data    = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            GnotifyHelper::sendSmsByGnotify($this->phone, $this->content, $this->data);
            SmsLogHelper::insertLog([
                'phone'   => $this->phone,
                'content' => $this->content,
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
