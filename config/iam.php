<?php

return [
    'validator' => env('IAM_VALIDATOR', 'online'),
    'web'       => [],
    'api'       => [
        'authUrl'      => env('IAM_AUTH_URL'),
        'clientId'     => env('IAM_CLIENT_ID'),
        'clientSecret' => env('IAM_CLIENT_SECRET'),
        'callback'     => env('IAM_CALLBACK'),
    ],
    'mobile_app' => [],
];
