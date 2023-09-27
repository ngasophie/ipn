<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\WorkTypeService;

class WorkTypeConsumer extends KafkaConsumer
{
    public $groupId     = '';
    public $topicNames  = [];
    public $avroSubject = '';
    public $avroVersion = 1;

    public function __construct()
    {
        $this->topicNames  = explode(',', env('WORK_TYPE_TOPIC', []));
        $this->avroSubject = env('WORK_TYPE_SCHEMA_AVRO', []);
        $this->groupId     =  env('WORK_TYPE_CONSUMER_GROUP', '');
        parent::__construct();
    }

    public function processMessage($payload)
    {
        $workTypeService = resolve(WorkTypeService::class);
        $workTypeService->handleData($payload);

        Log::info('save work type success');
    }
}
