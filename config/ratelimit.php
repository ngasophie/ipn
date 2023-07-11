<?php

return [
    'api' => [
        'limit'  => env('RATE_LIMIT_API', 120),
        'time'   => env('RATE_LIMIT_API_TIME', 1),
        'unit'   => env('RATE_LIMIT_API_TIME_UNIT', 'minute'),
    ],
    'external-api' => [
        'limit'  => env('RATE_LIMIT_EXTERNAL_API', 600),
        'time'   => env('RATE_LIMIT_EXTERNAL_API_TIME', 1),
        'unit'   => env('RATE_LIMIT_EXTERNAL_API_TIME_UNIT', 'minute'),
    ],
];
