<?php

namespace Module\Common\Console\Commands;

use Illuminate\Console\Command;
use Module\Common\Kafka\Consumers\MasterProfileConsumer;

class MasterProfileConsumerCommand extends Command
{
    protected $signature   = 'kafka:consume:master-profiles';
    protected $description = 'Consume messages from master-profiles topic Kafka';

    public function handle(): void
    {
        $this->info('Start consuming messages from master-profiles topic Kafka...');
        $consumer = resolve(MasterProfileConsumer::class);
        $consumer->consume();
    }
}
