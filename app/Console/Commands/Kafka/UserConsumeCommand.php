<?php

namespace App\Console\Commands\Kafka;

use Illuminate\Console\Command;
use App\Kafka\Consumers\UserConsumer;

class UserConsumeCommand extends Command
{
    protected $signature   = 'kafka:consume:user';
    protected $description = 'Consume messages from user topic Kafka';

    public function handle(): void
    {
        $this->info('Start consuming messages from user topic Kafka...');
        $consumer = resolve(UserConsumer::class);
        $consumer->consume();
    }
}
