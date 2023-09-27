<?php

namespace Module\Common\Console\Commands;

use Illuminate\Console\Command;
use Module\Common\Kafka\Consumers\EmpProfileConsumer;

class EmpProfileConsumerCommand extends Command
{
    protected $signature   = 'kafka:consume:emp-profiles';
    protected $description = 'Consume messages from emp-profiles topic Kafka';

    public function handle(): void
    {
        $this->info('Start consuming messages from emp-profiles topic Kafka...');
        $consumer = resolve(EmpProfileConsumer::class);
        $consumer->consume();
    }
}
