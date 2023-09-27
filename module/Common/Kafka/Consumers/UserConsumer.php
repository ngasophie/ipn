<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\UserService;

class UserConsumer extends KafkaConsumer
{
    public $groupId     = 'hrm_policy_users_consumer';
    public $topicNames  = ['ghtk_avro_operations.ghtk.users'];
    public $avroSubject = 'ghtk_avro_operations.ghtk.users-value';
    public $avroVersion = 1;

    public function processMessage($payload)
    {
        $userService = resolve(UserService::class);
        $userService->handleData($payload);

        Log::info('save user success');
    }
}
