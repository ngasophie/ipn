<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\EmpProfileService;

class EmpProfileConsumer extends KafkaConsumer
{
    public $groupId     = '';
    public $topicNames  = [];
    public $avroSubject = '';
    public $avroVersion = 2;

    public function __construct()
    {
        $this->topicNames  = explode(',', env('EMP_PROFILE_TOPIC', []));
        $this->avroSubject = env('EMP_PROFILE_SCHEMA_AVRO', []);
        $this->groupId     =  env('EMP_PROFILE_CONSUMER_GROUP', '');
        parent::__construct();
    }

    public function processMessage($payload)
    {
        $empProfileService = resolve(EmpProfileService::class);
        $empProfileService->handleData($payload);

        Log::info('save emp_profiles success');
    }
}
