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

    'paystack' => [
        'key' => env('PAYSTACK_PUBLIC_KEY'),
        'secret' => env('PAYSTACK_SECRET_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'oracle' => [
        'base_url' => env('ORACLE_API_BASE_URL', 'https://api.oracle.com/banking/payments/v1'),
        'api_key' => env('ORACLE_API_KEY'),
        'client_id' => env('ORACLE_CLIENT_ID'),
        'client_secret' => env('ORACLE_CLIENT_SECRET'),
    ],

    'crypto' => [
        'conversion_provider' => env('CRYPTO_CONVERSION_PROVIDER', 'oracle'),
        'conversion_fee_percent' => env('CRYPTO_CONVERSION_FEE_PERCENT', 1.5),
        'min_conversion_amount' => env('CRYPTO_MIN_CONVERSION_AMOUNT', 50),
        'min_payout_amount' => env('CRYPTO_MIN_PAYOUT_AMOUNT', 20),
        'network' => env('CRYPTO_NETWORK', 'testnet'),
        'coinmarketcap_key' => env('COINMARKETCAP_API_KEY'),
        'eth_rpc_url' => env('ETH_RPC_URL'),
        'btc_rpc_url' => env('BTC_RPC_URL'),
        'sol_rpc_url' => env('SOL_RPC_URL'),
        'hot_wallet_address' => env('HOT_WALLET_ADDRESS'),
    ],

];
