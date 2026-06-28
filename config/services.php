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

    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
    ],

    'cricket' => [
        'key' => env('CRICKET_API_KEY'),
        'current_matches_url' => env('CRICKET_CURRENT_MATCHES_URL', 'https://api.cricapi.com/v1/currentMatches'),
        'series_info_url' => env('CRICKET_SERIES_INFO_URL', 'https://api.cricapi.com/v1/series_info'),
        'series_id' => env('CRICKET_SERIES_ID'),
    ],

    'football' => [
        'key' => env('FOOTBALL_API_KEY'),
        'base_url' => env('FOOTBALL_API_BASE_URL', 'https://api.football-data.org/v4'),
        'competition' => env('FOOTBALL_COMPETITION', 'PL'),
    ],

];
