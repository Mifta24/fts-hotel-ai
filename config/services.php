<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    'openrouter' => [
        'key' => env('OPENROUTER_API_KEY'),
        'base_url' => env('OPENROUTER_BASE_URL', 'https://openrouter.ai/api/v1'),
        'tts_model' => env('OPENROUTER_TTS_MODEL', 'google/gemini-3.8-flash-lite-tts'),
        'tts_voice' => env('OPENROUTER_TTS_VOICE', 'Sulafat'),
        'tts_daily_limit' => (int) env('OPENROUTER_TTS_DAILY_LIMIT', 300),
    ],

    'local_llm' => [
        'base_url' => env('LOCAL_LLM_BASE_URL'),
        'api_key' => env('LOCAL_LLM_API_KEY'),
        'model' => env('LOCAL_LLM_MODEL'),
    ],

];
