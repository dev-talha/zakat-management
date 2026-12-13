<?php

return [
    'enabled' => (bool) env('PORICHOY_ENABLED', false),
    'sandbox' => (bool) env('PORICHOY_SANDBOX', true),
    'api_url' => env('PORICHOY_API_URL', 'https://api.porichoygov.com/api/v2/verifications/autofill'),
    'api_key' => env('PORICHOY_API_KEY', ''),
    'timeout' => (int) env('PORICHOY_TIMEOUT', 10),
];
