<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\MasterProfileService;

class MasterProfileConsumer extends KafkaConsumer
{
    public $groupId     = 'hrm_policy_master_profiles_consumer';
    public $topicNames  = ['ghtk_avro_operations.ghtk.master_profiles'];
    public $avroSubject = 'ghtk_avro_operations.ghtk.master_profiles-value';
    public $avroVersion = 1;

    public function processMessage($payload)
    {
        $masterProfileService = resolve(MasterProfileService::class);
        $masterProfileService->handleData($payload);

        Log::info('save master_profiles success');
    }
}
