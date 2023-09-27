<?php

namespace Module\Common\Console\Commands;

use Illuminate\Console\Command;
use Module\Common\Kafka\Consumers\UserWorkTypeConsumer;

class UserWorkTypeConsumerCommand extends Command
{
    protected $signature   = 'kafka:consume:user-work-types';
    protected $description = 'Consume messages from user-work-types topic Kafka';

    public function handle(): void
    {
        $this->info('Start consuming messages from user-work-types topic Kafka...');
        $consumer = resolve(UserWorkTypeConsumer::class);
        $consumer->consume();
    }
}
