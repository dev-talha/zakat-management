<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SSLCommerz Sandbox or Production Mode
    |--------------------------------------------------------------------------
    | Set SSLCZ_SANDBOX=true for testing (uses testbox / qwerty).
    | Set SSLCZ_SANDBOX=false for live production.
    */
    'sandbox' => env('SSLCZ_SANDBOX', true),

    'store_id' => env('SSLCZ_STORE_ID', 'testbox'),
    'store_password' => env('SSLCZ_STORE_PASSWORD', 'qwerty'),

    'currency' => env('SSLCZ_CURRENCY', 'BDT'),

    /*
    | API Base Domains
    */
    'api_domain' => env('SSLCZ_SANDBOX', true)
        ? 'https://sandbox.sslcommerz.com'
        : 'https://securepay.sslcommerz.com',
];
