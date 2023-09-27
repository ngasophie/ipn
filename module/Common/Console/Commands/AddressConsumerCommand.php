<?php

namespace Module\Common\Console\Commands;

use Illuminate\Console\Command;
use Module\Common\Kafka\Consumers\AddressConsumer;

class AddressConsumerCommand extends Command
{
    protected $signature   = 'kafka:consume:addresses';
    protected $description = 'Consume messages from addresses topic Kafka';

    public function handle(): void
    {
        $this->info('Start consuming messages from addresses topic Kafka...');
        $consumer = resolve(AddressConsumer::class);
        $consumer->consume();
    }
}
