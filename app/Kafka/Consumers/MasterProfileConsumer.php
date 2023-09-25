<?php

namespace App\Kafka\Consumers;

use App\Services\ErpUserWorkType\ErpUserWorkTypeService;
use Illuminate\Support\Facades\Log;

class MasterProfileConsumer extends KafkaConsumer
{
    public $connection  = 'erp';
    public $groupId     = '';
    public $topicNames  = [];
    public $avroSubject = '';
    public $avroVersion = 1;

    public function __construct()
    {
        $this->topicNames = explode(',', env('MASTER_PROFILE_TOPIC', []));
        $this->avroSubject = env('MASTER_PROFILE_SCHEMA_AVRO', []);
        $this->groupId =  env('MASTER_PROFILE_CONSUMER_GROUP', '');
        parent::__construct();
    }
    public function processMessage($payload)
    {
//        $userWorkTypeService = resolve(ErpUserWorkTypeService::class);
//        $userWorkTypeService->handleDataUserWorkType($payload);
//
//        Log::info('save work type success');
    }
}
