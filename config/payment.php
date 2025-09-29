<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuration des paiements TrackMusic
    |--------------------------------------------------------------------------
    |
    | Configuration pour le système de paiement Wave
    |
    */

    'default_currency' => env('PAYMENT_CURRENCY', 'XOF'),
    
    'commission_rate' => env('PLATFORM_COMMISSION', 15), // 15% de commission plateforme
    
    'wave' => [
        'enabled' => env('WAVE_ENABLED', true),
        'api_key' => env('WAVE_API_KEY'),
        'api_secret' => env('WAVE_API_SECRET'),
        'environment' => env('WAVE_ENV', 'sandbox'), // sandbox ou production
        'base_url' => env('WAVE_ENV', 'sandbox') === 'sandbox' 
            ? 'https://api.sandbox.wave.com'
            : 'https://api.wave.com',
        'callback_url' => env('APP_URL') . '/webhooks/wave',
        'webhook_secret' => env('WAVE_WEBHOOK_SECRET'),
    ],
    
    'transaction_timeout' => 15, // minutes
    
    'supported_currencies' => [
        'XOF', // Franc CFA (Sénégal, Côte d'Ivoire, etc.)
        'XAF', // Franc CFA (Cameroun, etc.)
        'GNF', // Franc guinéen
        'USD', // Dollar US
    ],
];