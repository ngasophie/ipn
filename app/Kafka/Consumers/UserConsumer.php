<?php

namespace App\Kafka\Consumers;

use App\Services\ErpUser\ErpUserService;
use Illuminate\Support\Facades\Log;

class UserConsumer extends KafkaConsumer
{
    public $connection  = 'erp';
    public $groupId     = 'hrm-policy-user';
    public $topicNames  = [];
    public $avroSubject = '';
    public $avroVersion = 1;
    public function __construct()
    {
        $this->topicNames = explode(',', env('USER_TOPIC', []));
        $this->avroSubject = env('USER_SCHEMA_AVRO', '');
        $this->groupId =  env('USER_CONSUMER_GROUP', '');
        parent::__construct();
    }
    public function processMessage($payload)
    {
        $userService = resolve(ErpUserService::class);
        $userService->handleDataUser($payload);

        Log::info('save user success');
    }
}
