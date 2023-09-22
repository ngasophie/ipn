<?php

namespace App\Kafka\ConsumerTopics;

use RdKafka\Message;

abstract class KafkaConsumerTopic
{
    public $consumerTopic;
    public $config;
    public $topicName;
    public $partition = 0;
    public $consumer;

    public function __construct()
    {
        $conf = new \RdKafka\Conf();
        foreach ($this->config as $key => $value) {
            if (!isset($value)) {
                continue;
            }
            $conf->set($key, $value);
        }
        $this->consumer = new \RdKafka\Consumer($conf);
        $this->consumer->setLogLevel(LOG_DEBUG);
        $this->consumerTopic = $this->consumer->newTopic($this->topicName);
    }

    public function consume()
    {
        $this->consumerTopic->consumeStart($this->partition, RD_KAFKA_OFFSET_BEGINNING);
        while (true) {
            $message = $this->consumerTopic->consume($this->partition, 120 * 1000);
            if (!isset($message) || !isset($message->err)) {
                echo 'Empty message error: ' . json_encode($message ?? '') . PHP_EOL;
                continue;
            }
            switch ($message->err) {
                case RD_KAFKA_RESP_ERR_NO_ERROR:
                    $this->processMessage($message);
                    break;
                case RD_KAFKA_RESP_ERR__PARTITION_EOF:
                    echo "No more messages; will wait for more\n";
                    break;
                case RD_KAFKA_RESP_ERR__TIMED_OUT:
                    echo "Timed out\n";
                    break;
                default:
                    throw new \Exception($message->errstr(), $message->err);
                    break;
            }
        }
    }

    abstract public function processMessage(Message $message);
}
