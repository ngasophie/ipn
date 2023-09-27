<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\AddressService;

class AddressConsumer extends KafkaConsumer
{
    public $groupId     = '';
    public $topicNames  = [];
    public $avroSubject = '';
    public $avroVersion = 1;

    public function __construct()
    {
        $this->topicNames  = explode(',', env('ADDRESS_TOPIC', []));
        $this->avroSubject = env('ADDRESS_SCHEMA_AVRO', []);
        $this->groupId     =  env('ADDRESS_CONSUMER_GROUP', '');
        parent::__construct();
    }

    public function processMessage($payload)
    {
        $addressService = resolve(AddressService::class);
        $addressService->handleData($payload);

        Log::info('save address success');
    }
}
