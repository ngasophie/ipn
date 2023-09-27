<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\WorkTypeService;

class WorkTypeConsumer extends KafkaConsumer
{
    public $groupId     = 'hrm_policy_work_types_consumer';
    public $topicNames  = ['ghtk_avro_operations.ghtk.work_types'];
    public $avroSubject = 'ghtk_avro_operations.ghtk.work_types-value';
    public $avroVersion = 1;

    public function processMessage($payload)
    {
        $workTypeService = resolve(WorkTypeService::class);
        $workTypeService->handleData($payload);

        Log::info('save work type success');
    }
}
