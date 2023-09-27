<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\EmpPositionService;

class EmpPositionConsumer extends KafkaConsumer
{
    public $groupId     = 'hrm_policy_emp_positions_consumer';
    public $topicNames  = ['ghtk_avro_operations.ghtk.emp_positions'];
    public $avroSubject = 'ghtk_avro_operations.ghtk.emp_positions-value';
    public $avroVersion = 1;

    public function processMessage($payload)
    {
        $empPositionService = resolve(EmpPositionService::class);
        $empPositionService->handleData($payload);

        Log::info('save emp_positions success');
    }
}
