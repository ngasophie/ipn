<?php

namespace App\Kafka\Consumers;

use App\Kafka\Avro\AvroMessage;
use App\Kafka\Avro\SchemaRegistry;
use Illuminate\Support\Facades\Log;

abstract class KafkaConsumer
{
    public $connection  = 'kafka_bigdata';
    public $topicNames  = [];
    public $groupId     = '';
    public $avroSubject = '';
    public $avroVersion;
    public $avroSchema = '';
    public $avroId;
    public $config     = [
        //        'auto.offset.reset'    => 'earliest',
        'enable.partition.eof' => 'true',
    ];
    public $consumer;

    /**
     * @throws \Exception
     */
    public function __construct()
    {
        if (empty($this->topicNames)) {
            throw new \Exception('topicNames must be defined.');
        }

        if (empty($this->groupId)) {
            throw new \Exception('groupId must be defined.');
        }

        if (!str_starts_with($this->groupId, config('kafka.prefix'))) {
            throw new \Exception("groupId must start with '" . config('kafka.prefix') . "'.");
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

        $consumerConf     = new \RdKafka\Conf();
        $connectionConfig = config('kafka.connection.' . $this->connection);
        if (empty($connectionConfig)) {
            throw new \Exception('kafka connection not found.');
        }
        $this->config             = array_merge($this->config, $connectionConfig);
        $this->config['group.id'] = $this->groupId;
        foreach ($this->config as $key => $value) {
            if (!isset($value)) {
                continue;
            }
            $consumerConf->set($key, $value);
        }
        $this->consumer = new \RdKafka\KafkaConsumer($consumerConf);
        $this->consumer->subscribe($this->topicNames);
        Log::info('sucribe ' . json_encode($this->topicNames));
    }

    /**
     * @throws \Exception
     */
    public function consume()
    {
        while (true) {
            $message = $this->consumer->consume(120 * 1000);
            if (!isset($message) || !isset($message->err)) {
                echo 'KafkaConsumer empty message error: ' . json_encode($message ?? '') . PHP_EOL;
                continue;
            }

            switch ($message->err) {
                case RD_KAFKA_RESP_ERR_NO_ERROR:
                    $payload = $message->payload;
                    if (!empty($this->avroSchema)) {
                        $payload = AvroMessage::decode($payload, $this->avroSchema, $this->avroId);
                    }
                    $this->processMessage($payload);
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

    abstract protected function processMessage($payload);
}
