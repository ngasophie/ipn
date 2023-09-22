<?php

namespace App\Kafka\Producers;

use App\Kafka\Avro\AvroMessage;
use App\Kafka\Avro\SchemaRegistry;

abstract class KafkaProducer
{
    public $connection  = 'erp-product';
    public $topicName   = '';
    public $avroSubject = '';
    public $avroVersion;
    public $avroId;
    public $avroSchema = '';
    public $key;
    public $config = [];
    public $producer;
    public $topic;

    /**
     * @throws \Exception
     */
    public function __construct()
    {
        if (empty($this->topicName)) {
            throw new \Exception('topicName must be defined.');
        }
        if (!str_starts_with($this->topicName, config('kafka.prefix'))) {
            throw new \Exception("topicName must start with '" . config('kafka.prefix') . "'.");
        }
        if (!empty($this->avroSubject)) {
            if (empty($this->avroVersion)) {
                throw new \Exception('avroVersion must be defined.');
            }
            $schema = resolve(SchemaRegistry::class)->getVersionSchema($this->avroSubject, $this->avroVersion);
            if (empty($schema['schema'])) {
                throw new \Exception('avro schema version not found.');
            }
            $this->avroSchema = $schema['schema'];
            $this->avroId     = $schema['id'];
        }

        $producerConf     = new \RdKafka\Conf();
        $connectionConfig = config('kafka.connection.' . $this->connection);
        if (empty($connectionConfig)) {
            throw new \Exception('kafka connection not found.');
        }
        $this->config = array_merge($this->config, $connectionConfig);

        foreach ($this->config as $key => $value) {
            if (!isset($value)) {
                continue;
            }
            $producerConf->set($key, $value);
        }

        $this->producer = new \RdKafka\Producer($producerConf);
        $this->topic    = $this->producer->newTopic($this->topicName);
    }

    public function publish($payload, $msg_opaque = null)
    {
        if (!empty($this->avroSchema) && !empty($this->avroId)) {
            $payload = AvroMessage::encode($payload, $this->avroSchema, $this->avroId);
        }

        $this->topic->produce(RD_KAFKA_PARTITION_UA, 0, $payload, $this->key, $msg_opaque);
        $this->producer->poll(0);
        for ($flushRetries = 0; $flushRetries < 10; ++$flushRetries) {
            $result = $this->producer->flush(10000);
            if (RD_KAFKA_RESP_ERR_NO_ERROR === $result) {
                break;
            }
        }

        if (RD_KAFKA_RESP_ERR_NO_ERROR !== $result) {
            throw new \RuntimeException('Was unable to flush, messages might be lost!');
        }
    }
}
