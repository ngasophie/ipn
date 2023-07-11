<?php

namespace App\Jobs;

use App\Services\Gchat\GchatService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GchatSendMessageJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * The name of the queue the job should be sent to.
     */
    public ?string $defaultQueue = '{gchatjobs}';

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 2;

    public $channel_id;
    public $message;
    public $desc;
    public $access_token;

    /**
     * @param string       $channel_id
     * @param string       $message
     * @param array|string $desc
     * @param string       $access_token
     */
    public function __construct($channel_id, $message, $desc = null, $access_token = null)
    {
        $this->access_token = $access_token;
        $this->channel_id   = $channel_id;
        $this->message      = $message;
        $this->desc         = $desc;

        $this->queue = $this->defaultQueue;
    }

    public function handle()
    {
        try {
            $response = GchatService::sendMessageToChannel($this->channel_id, $this->message, $this->desc, accessToken: $this->access_token);

            if ($response->failed() || !$response['success']) {
                $this->fail($response->toException());
            }
        } catch (\Throwable $e) {
            logger()->error($e);
        }
    }
}
