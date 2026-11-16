<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'flitt' => [
        'merchant_id' => env('FLITT_MERCHANT_ID'),
        'secret_key' => env('FLITT_SECRET_KEY'),
    ],

    'tbc' => [
        'sandbox' => filter_var(env('TBC_SANDBOX', true), FILTER_VALIDATE_BOOLEAN),
        'api_key' => env('TBC_API_KEY'),
        'api_secret' => env('TBC_API_SECRET'),
        'merchant_key' => env('TBC_MERCHANT_KEY'),
        'campaign_id' => env('TBC_CAMPAIGN_ID'),
    ],

    'bog' => [
        'sandbox' => filter_var(env('BOG_SANDBOX', true), FILTER_VALIDATE_BOOLEAN),
        'public_key' => env('BOG_PUBLIC_KEY'),
        'secret_key' => env('BOG_SECRET_KEY'),
        'client_id' => env('BOG_CLIENT_ID', env('BOG_PUBLIC_KEY')),
        'client_secret' => env('BOG_CLIENT_SECRET', env('BOG_SECRET_KEY')),
        'token_url' => env('BOG_TOKEN_URL'),
        'orders_url' => env('BOG_ORDERS_URL'),
        'verify_callback' => env('BOG_VERIFY_CALLBACK', true),
        'callback_public_key' => env('BOG_CALLBACK_PUBLIC_KEY', implode("\n", [
            '-----BEGIN PUBLIC KEY-----',
            'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAu4RUyAw3+CdkS3ZNILQh',
            'zHI9Hemo+vKB9U2BSabppkKjzjjkf+0Sm76hSMiu/HFtYhqWOESryoCDJoqffY0Q',
            '1VNt25aTxbj068QNUtnxQ7KQVLA+pG0smf+EBWlS1vBEAFbIas9d8c9b9sSEkTrr',
            'TYQ90WIM8bGB6S/KLVoT1a7SnzabjoLc5Qf/SLDG5fu8dH8zckyeYKdRKSBJKvhx',
            'tcBuHV4f7qsynQT+f2UYbESX/TLHwT5qFWZDHZ0YUOUIvb8n7JujVSGZO9/+ll/g',
            '4ZIWhC1MlJgPObDwRkRd8NFOopgxMcMsDIZIoLbWKhHVq67hdbwpAq9K9WMmEhPn',
            'PwIDAQAB',
            '-----END PUBLIC KEY-----',
        ])),
    ],

];
