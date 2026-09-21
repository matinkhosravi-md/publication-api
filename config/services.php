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
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'chatbot' => [
        // This endpoint is intentionally kept server-side. The frontend must
        // call this Laravel API rather than the private completion service.
        'rag_activated' => env('RAG_ACTIVATED', true),
        'url' => env('CHATBOT_URL'),
        'key' => env('CHATBOT_KEY'),
        'timeout' => (int) env('CHATBOT_TIMEOUT', 30),
    ],

    'openai' => [
        'base_url' => env('OPENAI_BASEURL'),
        'key' => env('OPENAI_KEY'),
        'model' => env('OPENAI_MODEL'),
    ],

];
