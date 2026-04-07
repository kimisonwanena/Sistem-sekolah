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
    |--------------------------------------------------------------------------
    | WhatsApp Service Configuration
    |--------------------------------------------------------------------------
    |
    | Configure your WhatsApp provider here. Supported providers:
    | - wablas: Wablas API (https://wablas.com)
    | - twilio: Twilio WhatsApp
    | - wa_business: WhatsApp Business API (Meta)
    |
    */

    'whatsapp' => [
        'provider' => env('WHATSAPP_PROVIDER', 'wablas'),
        
        // Wablas configuration
        'wablas_token' => env('WABLAS_TOKEN'),
        'wablas_url' => env('WABLAS_URL', 'https://solo.wablas.com'),
        
        // Twilio configuration
        'twilio_sid' => env('TWILIO_WHATSAPP_SID'),
        'twilio_token' => env('TWILIO_WHATSAPP_TOKEN'),
        'twilio_from' => env('TWILIO_WHATSAPP_FROM'),
        
        // WhatsApp Business API configuration
        'wa_business_token' => env('WHATSAPP_BUSINESS_TOKEN'),
        'wa_business_phone_id' => env('WHATSAPP_BUSINESS_PHONE_ID'),
    ],

];
