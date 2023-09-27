<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\EmpProfileService;

class EmpProfileConsumer extends KafkaConsumer
{
    public $groupId     = 'hrm_policy_emp_profiles_consumer';
    public $topicNames  = ['ghtk_avro_operations.ghtk.emp_profiles'];
    public $avroSubject = 'ghtk_avro_operations.ghtk.emp_profiles-value';
    public $avroVersion = 2;

    public function processMessage($payload)
    {
        $empProfileService = resolve(EmpProfileService::class);
        $empProfileService->handleData($payload);

        Log::info('save emp_profiles success');
    }
}
