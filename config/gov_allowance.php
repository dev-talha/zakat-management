<?php

return [
    /*
     * Driver: 'mock' (academic/demo simulator) or 'api' (live BD Gov / DSS MIS REST API).
     * Can also be overridden dynamically via Super Admin Settings (group: 'gov_allowance').
     */
    'driver' => env('GOV_ALLOWANCE_DRIVER', 'mock'),

    'api_url' => env('GOV_ALLOWANCE_API_URL', ''),
    'api_key' => env('GOV_ALLOWANCE_API_KEY', ''),
    'timeout' => (int) env('GOV_ALLOWANCE_TIMEOUT', 10),
];
