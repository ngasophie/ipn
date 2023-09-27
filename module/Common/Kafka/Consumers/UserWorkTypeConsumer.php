<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\UserWorkTypeService;

class UserWorkTypeConsumer extends KafkaConsumer
{
    public $groupId     = '';
    public $topicNames  = [];
    public $avroSubject = '';
    public $avroVersion = 1;

    public function __construct()
    {
        $this->topicNames  = explode(',', env('USER_WORK_TYPE_TOPIC', []));
        $this->avroSubject = env('USER_WORK_TYPE_SCHEMA_AVRO', []);
        $this->groupId     =  env('USER_WORK_TYPE_CONSUMER_GROUP', '');
        parent::__construct();
    }

    public function processMessage($payload)
    {
        $userWorkTypeService = resolve(UserWorkTypeService::class);
        $userWorkTypeService->handleData($payload);

        Log::info('save user work type success');
    }
}
