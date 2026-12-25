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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],
    'twilio' => [
        'sid' => env('TWILIO_SID'),
        'token' => env('TWILIO_AUTH_TOKEN'),
        'verify_sid' => env('TWILIO_VERIFY_SID'),
    ],
    'msg91' => [
    'auth_key' => env('MSG91_AUTH_KEY'),
    'template_id' => env('MSG91_TEMPLATE_ID'),
],
    'google' => [

        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),

        'reviews_redirect' => env('GOOGLE_REVIEWS_REDIRECT_URI'),
        'refresh_token' => env('GOOGLE_REFRESH_TOKEN'),
        'location_id' => env('GOOGLE_LOCATION_ID'),
    ],

'whatsapp' => [
    'version' => env('WHATSAPP_API_VERSION', 'v25.0'),
    'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
    'token' => env('WHATSAPP_ACCESS_TOKEN'),
    'verify_token' => env('WHATSAPP_VERIFY_TOKEN'),
],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],
    'shiprocket' => [
        'key' => env('SHIPROCKET_API_KEY'),
        'secret' => env('SHIPROCKET_SECRET'),
        'base' => env('SHIPROCKET_BASE_URL'),
    ],
    'nimbuspost' => [
    'api_key' => env('NIMBUSPOST_API_KEY'),
    'api_secret' => env('NIMBUSPOST_API_SECRET'),
],
    'shiprocket_checkout' => [
    'key' => env('SHIPROCKET_CHECKOUT_KEY'),
    'secret' => env('SHIPROCKET_CHECKOUT_SECRET'),
],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

];
