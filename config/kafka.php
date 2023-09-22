<?php

return [
    'connection' => [
        'erp' => [
            'metadata.broker.list' => env('KAFKA_BROKER_LIST'),
            'security.protocol'    => 'SASL_PLAINTEXT',
            'sasl.mechanism'       => 'SCRAM-SHA-256',
            'sasl.username'        => env('KAFKA_USERNAME'),
            'sasl.password'        => env('KAFKA_PASSWORD'),
        ],
    ],
    'schema-registry' => [
        'erp' => [
            'domain'   => env('KAFKA_SCHEMA_REGISTRY_DOMAIN'),
            'username' => env('KAFKA_SCHEMA_REGISTRY_USERNAME'),
            'password' => env('KAFKA_SCHEMA_REGISTRY_PASSWORD'),
        ],
    ],
];
