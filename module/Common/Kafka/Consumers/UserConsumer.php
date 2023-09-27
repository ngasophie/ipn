<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\UserService;

class UserConsumer extends KafkaConsumer
{
    public $groupId     = '';
    public $topicNames  = [];
    public $avroSubject = '';
    public $avroVersion = 1;

    public function __construct()
    {
        $this->topicNames  = explode(',', env('USER_TOPIC', []));
        $this->avroSubject = env('USER_SCHEMA_AVRO', '');
        $this->groupId     =  env('USER_CONSUMER_GROUP', '');
        parent::__construct();
    }

    public function processMessage($payload)
    {
        $userService = resolve(UserService::class);
        $userService->handleData($payload);

        Log::info('save user success');
    }
}
