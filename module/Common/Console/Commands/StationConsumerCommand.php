<?php

namespace Module\Common\Console\Commands;

use Illuminate\Console\Command;
use Module\Common\Kafka\Consumers\StationConsumer;

class StationConsumerCommand extends Command
{
    protected $signature   = 'kafka:consume:stations';
    protected $description = 'Consume messages from stations topic Kafka';

    public function handle(): void
    {
        $this->info('Start consuming messages from stations topic Kafka...');
        $consumer = resolve(StationConsumer::class);
        $consumer->consume();
    }
}
