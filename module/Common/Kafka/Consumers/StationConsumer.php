<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\StationService;

class StationConsumer extends KafkaConsumer
{
    public $groupId     = 'hrm_policy_stations_consumer';
    public $topicNames  = ['ghtk_avro_operations.ghtk.stations'];
    public $avroSubject = 'ghtk_avro_operations.ghtk.stations-value';
    public $avroVersion = 1;

    public function processMessage($payload)
    {
        $stationService = resolve(StationService::class);
        $stationService->handleData($payload);

        Log::info('save stations success');
    }
}
