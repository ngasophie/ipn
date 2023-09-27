<?php

return [
    'prefix'     => env('KAFKA_PREFIX', 'hrm_policy'),
    'connection' => [
        'kafka_bigdata' => [
            'metadata.broker.list' => env('KAFKA_BIGDATA_METADATA_BROKER_LIST'),
            'security.protocol'    => 'SASL_PLAINTEXT',
            'sasl.mechanism'       => 'SCRAM-SHA-256',
            'sasl.username'        => env('KAFKA_BIGDATA_SASL_USERNAME'),
            'sasl.password'        => env('KAFKA_BIGDATA_SASL_PASSWORD'),
        ],
    ],
    'schema-registry' => [
        'erp' => [
            'domain'   => env('KAFKA_BIGDATA_SCHEMA_REGISTRY_DOMAIN'),
            'username' => env('KAFKA_BIGDATA_SCHEMA_REGISTRY_USERNAME'),
            'password' => env('KAFKA_BIGDATA_SCHEMA_REGISTRY_PASSWORD'),
        ],
    ],
];
