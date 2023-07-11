<?php

return [
    'host'                     => env('GCHAT_URL'),
    'trust_key'                => env('GCHAT_TRUST_KEY'),
    'alert_db_channel'         => env('GCHAT_ALERT_DATABASE_CHANNEL_ID'),
    'alert_http_channel'       => env('GCHAT_ALERT_HTTP_CHANNEL_ID'),
    'alert_404_channel'        => env('GCHAT_ALERT_404_CHANNEL_ID'),
    'alert_rate_limit_channel' => env('GCHAT_ALERT_RATE_LIMIT_CHANNEL_ID'),
    'alert_common_channel'     => env('GCHAT_ALERT_COMMON_CHANNEL_ID'),
    'domain_chat'              => env('GCHAT_ME_URL'),
];
