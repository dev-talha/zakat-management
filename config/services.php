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
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'sms' => [
        'dev_mode' => env('OTP_DEV_MODE', true),
        'api_key' => env('SMSBD_API_KEY'),
        'default_otp' => env('OTP_DEV_DEFAULT', '1234'),
    ],

    'zakat_ml' => [
        'driver' => env('ZAKAT_ML_DRIVER', 'heuristic'),
        'endpoint' => env('ZAKAT_ML_ENDPOINT', 'http://127.0.0.1:8000/predict'),
        'model_version' => env('ZAKAT_ML_MODEL_VERSION', 'v1.0.0-heuristic'),
    ],

];
