<?php

namespace Module\Common\Console\Commands;

use Illuminate\Console\Command;
use Module\Common\Kafka\Consumers\EmpPositionConsumer;

class EmpPositionConsumerCommand extends Command
{
    protected $signature   = 'kafka:consume:emp-positions';
    protected $description = 'Consume messages from emp-positions topic Kafka';

    public function handle(): void
    {
        $this->info('Start consuming messages from emp-positions topic Kafka...');
        $consumer = resolve(EmpPositionConsumer::class);
        $consumer->consume();
    }
}
