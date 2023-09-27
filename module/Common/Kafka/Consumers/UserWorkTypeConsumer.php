<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\UserWorkTypeService;

class UserWorkTypeConsumer extends KafkaConsumer
{
    public $groupId     = 'hrm_policy_user_work_types_consumer';
    public $topicNames  = ['ghtk_avro_operations.ghtk.users_work_types'];
    public $avroSubject = 'ghtk_avro_operations.ghtk.users_work_types-value';
    public $avroVersion = 1;

    public function processMessage($payload)
    {
        $userWorkTypeService = resolve(UserWorkTypeService::class);
        $userWorkTypeService->handleData($payload);

        Log::info('save user work type success');
    }
}
