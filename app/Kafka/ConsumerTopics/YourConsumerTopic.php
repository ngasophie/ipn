<?php

namespace App\Kafka\ConsumerTopics;

use RdKafka\Message;

class YourConsumerTopic extends KafkaConsumerTopic
{
    public $config = [
        'metadata.broker.list' => 'kafka1:9092,kafka2:9092,kafka3:9092',
    ];
    public $topicName = 'topic-test-1';
    //    protected int $partition = -1;

    public function processMessage(Message $message)
    {
        var_dump($message->payload);
    }
}
