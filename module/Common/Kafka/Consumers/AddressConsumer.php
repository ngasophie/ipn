<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\AddressService;

class AddressConsumer extends KafkaConsumer
{
    public $groupId     = 'hrm_policy_address_consumer';
    public $topicNames  = ['ghtk_avro_operations.ghtk.addresses'];
    public $avroSubject = 'ghtk_avro_operations.ghtk.addresses-value';
    public $avroVersion = 1;

    public function processMessage($payload)
    {
        $addressService = resolve(AddressService::class);
        $addressService->handleData($payload);

        Log::info('save address success');
    }
}
