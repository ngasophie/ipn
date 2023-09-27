<?php

return [
    /*
    |--------------------------------------------------------------------------
    | GHTK Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'ecom' => [
        'domain'          => env('ECOM_BASE_URL'),
        'client_id'       => env('ECOM_IAM_CLIENT_ID'),
        'client_secret'   => env('ECOM_IAM_CLIENT_SECRET'),
    ],
    'hrm-api' => [
        'domain'          => env('HRM_API_BASE_URL'),
    ],
    'eWallet' => [
        'domain'          => env('E_WALLET_DOMAIN', 'https://virtual-account.ghtkpay.vn'),
    ],
];
