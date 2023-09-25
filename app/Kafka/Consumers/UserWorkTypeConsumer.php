<?php

namespace App\Kafka\Consumers;

use App\Services\ErpUserWorkType\ErpUserWorkTypeService;
use Illuminate\Support\Facades\Log;

class UserWorkTypeConsumer extends KafkaConsumer
{
    public $connection  = 'erp';
    public $groupId     = 'hrm-policy-user-work-type';
    public $topicNames  = [];
    public $avroSubject = '';
    public $avroVersion = 1;

    public function __construct()
    {
        $this->topicNames = explode(',', env('USER_WORK_TYPE_TOPIC', []));
        $this->avroSubject = env('USER_WORK_TYPE_SCHEMA_AVRO', []);
        $this->groupId =  env('USER_WORK_TYPE_CONSUMER_GROUP', '');
        parent::__construct();
    }
    public function processMessage($payload)
    {
        $userWorkTypeService = resolve(ErpUserWorkTypeService::class);
        $userWorkTypeService->handleDataUserWorkType($payload);

        Log::info('save work type success');
    }
}
