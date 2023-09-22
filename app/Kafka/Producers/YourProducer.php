<?php

namespace App\Kafka\Producers;

class YourProducer extends KafkaProducer
{
    public $connection  = 'erp-testing';
    public $topicName   = 'kpi_api_topic_test';
    public $avroSubject = 'kpi_api_topic_test-value';
    public $avroVersion = 2;
}
