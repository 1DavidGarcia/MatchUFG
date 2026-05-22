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

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // ── Google Gemini AI ──────────────────────────────────────────────────────
    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
    ],

    // ── Wompi El Salvador ─────────────────────────────────────────────────────
    'wompi' => [
        'client_id'     => env('WOMPI_CLIENT_ID'),
        'client_secret' => env('WOMPI_CLIENT_SECRET'),
        'token_url'     => env('WOMPI_TOKEN_URL', 'https://id.wompi.sv/connect/token'),
        'api_url'       => env('WOMPI_API_URL', 'https://api.wompi.sv'),
        'audience'      => env('WOMPI_AUDIENCE', 'wompi_api'),
    ],

];

