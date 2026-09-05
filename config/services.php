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

    /*
     * No provider is wired yet: the log driver writes the message to the application log.
     * Adding a real panel means one more branch in SendSmsService and the keys below.
     */
    'sms' => [
        'driver' => env('SMS_DRIVER', 'log'),
        'key' => env('SMS_API_KEY'),
        'sender' => env('SMS_SENDER'),
    ],

    /*
     * There is no payment gateway yet, so a paid plan sends the user to this chat and the
     * admin activates the subscription with the packages:activate command.
     */
    'telegram' => [
        'purchase_url' => env('TELEGRAM_PURCHASE_URL'),
    ],

];
