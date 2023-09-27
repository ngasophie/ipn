<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\MasterProfileService;

class MasterProfileConsumer extends KafkaConsumer
{
    public $groupId     = '';
    public $topicNames  = [];
    public $avroSubject = '';
    public $avroVersion = 1;

    public function __construct()
    {
        $this->topicNames  = explode(',', env('MASTER_PROFILE_TOPIC', []));
        $this->avroSubject = env('MASTER_PROFILE_SCHEMA_AVRO', []);
        $this->groupId     =  env('MASTER_PROFILE_CONSUMER_GROUP', '');
        parent::__construct();
    }

    public function processMessage($payload)
    {
        $masterProfileService = resolve(MasterProfileService::class);
        $masterProfileService->handleData($payload);

        Log::info('save master_profiles success');
    }
}
