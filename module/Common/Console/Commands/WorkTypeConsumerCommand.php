<?php

namespace Module\Common\Console\Commands;

use Illuminate\Console\Command;
use Module\Common\Kafka\Consumers\WorkTypeConsumer;

class WorkTypeConsumerCommand extends Command
{
    protected $signature   = 'kafka:consume:work-types';
    protected $description = 'Consume messages from work-types topic Kafka';

    public function handle(): void
    {
        $this->info('Start consuming messages from work-types topic Kafka...');
        $consumer = resolve(WorkTypeConsumer::class);
        $consumer->consume();
    }
}
