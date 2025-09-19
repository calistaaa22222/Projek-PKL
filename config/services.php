<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | File ini menyimpan konfigurasi layanan pihak ketiga seperti Mailgun,
    | Postmark, AWS, Slack, Wablas, dll. Laravel akan ambil credential
    | dari file .env supaya lebih aman.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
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

    'wablas' => [
        'url'    => env('WABLAS_URL', 'https://surabaya.wablas.com'),
        'token'  => env('WABLAS_TOKEN'),
        'secret' => env('WABLAS_SECRET'),
    ],

];