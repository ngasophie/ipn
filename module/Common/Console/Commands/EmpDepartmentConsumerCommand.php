<?php

namespace Module\Common\Console\Commands;

use Illuminate\Console\Command;
use Module\Common\Kafka\Consumers\EmpDepartmentConsumer;

class EmpDepartmentConsumerCommand extends Command
{
    protected $signature   = 'kafka:consume:emp-departments';
    protected $description = 'Consume messages from emp-departments topic Kafka';

    public function handle(): void
    {
        $this->info('Start consuming messages from emp-departments topic Kafka...');
        $consumer = resolve(EmpDepartmentConsumer::class);
        $consumer->consume();
    }
}
