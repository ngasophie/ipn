<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\StationService;

class StationConsumer extends KafkaConsumer
{
    public $groupId     = '';
    public $topicNames  = [];
    public $avroSubject = '';
    public $avroVersion = 1;

    public function __construct()
    {
        $this->topicNames  = explode(',', env('STATION_TOPIC', []));
        $this->avroSubject = env('STATION_SCHEMA_AVRO', []);
        $this->groupId     =  env('STATION_CONSUMER_GROUP', '');
        parent::__construct();
    }

    public function processMessage($payload)
    {
        $stationService = resolve(StationService::class);
        $stationService->handleData($payload);

        Log::info('save stations success');
    }
}
