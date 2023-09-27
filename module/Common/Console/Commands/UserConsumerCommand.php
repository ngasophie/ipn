<?php

namespace Module\Common\Console\Commands;

use Illuminate\Console\Command;
use Module\Common\Kafka\Consumers\UserConsumer;

class UserConsumerCommand extends Command
{
    protected $signature   = 'kafka:consume:users';
    protected $description = 'Consume messages from users topic Kafka';

    public function handle(): void
    {
        $this->info('Start consuming messages from users topic Kafka...');
        $consumer = resolve(UserConsumer::class);
        $consumer->consume();
    }
}
