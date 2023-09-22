<?php

namespace App\Console\Commands\Kafka;

use App\Kafka\Consumers\UserWorkTypeConsumer;
use Illuminate\Console\Command;

class UserWorkTypeConsumeCommand extends Command
{
    protected $signature   = 'kafka:consume:user-work-type';
    protected $description = 'Consume messages from user work type Kafka';

    public function handle(): void
    {
        $this->info('Start consuming messages from user work type Kafka...');
        $consumer = resolve(UserWorkTypeConsumer::class);
        $consumer->consume();
    }
}
