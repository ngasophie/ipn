<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\EmpPositionService;

class EmpPositionConsumer extends KafkaConsumer
{
    public $groupId     = '';
    public $topicNames  = [];
    public $avroSubject = '';
    public $avroVersion = 1;

    public function __construct()
    {
        $this->topicNames  = explode(',', env('EMP_POSITION_TOPIC', []));
        $this->avroSubject = env('EMP_POSITION_SCHEMA_AVRO', []);
        $this->groupId     =  env('EMP_POSITION_CONSUMER_GROUP', '');
        parent::__construct();
    }

    public function processMessage($payload)
    {
        $empPositionService = resolve(EmpPositionService::class);
        $empPositionService->handleData($payload);

        Log::info('save emp_positions success');
    }
}
