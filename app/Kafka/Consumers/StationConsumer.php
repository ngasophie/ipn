<?php

namespace App\Kafka\Consumers;

use App\Services\ErpUserWorkType\ErpUserWorkTypeService;
use Illuminate\Support\Facades\Log;

class StationConsumer extends KafkaConsumer
{
    public $connection  = 'erp';
    public $groupId     = '';
    public $topicNames  = [];
    public $avroSubject = '';
    public $avroVersion = 1;

    public function __construct()
    {
        $this->topicNames = explode(',', env('STATION_TOPIC', []));
        $this->avroSubject = env('STATION_SCHEMA_AVRO', []);
        $this->groupId =  env('STATION_CONSUMER_GROUP', '');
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
