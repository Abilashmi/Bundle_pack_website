<?php

return [
    'name'        => env('APP_NAME', 'BRIX AI: Bundles & Upsells'),
    'env'         => env('APP_ENV', 'production'),
    'debug'       => env('APP_DEBUG', 'false') === 'true',
    'url'         => rtrim((string) env('APP_URL', 'http://localhost:8080'), '/'),
    'timezone'    => env('APP_TIMEZONE', 'UTC'),
    // Shows draft posts and case studies with a "Draft" ribbon. Local review only.
    'show_drafts' => env('SHOW_DRAFTS', 'false') === 'true',
];
