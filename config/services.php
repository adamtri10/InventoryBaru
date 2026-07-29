<?php

return [
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', env('GOOGLE_REDIRECT_URL')),
    ],

    'doku' => [
        'client_id' => env('DOKU_CLIENT_ID'),
        'secret_key' => env('DOKU_SECRET_KEY'),
        'base_url' => env('DOKU_BASE_URL', env('DOKU_ENVIRONMENT') === 'production'
            ? 'https://api.doku.com'
            : 'https://api-sandbox.doku.com'),
        'payment_due_date' => env('DOKU_PAYMENT_DUE_DATE', 60),
        'payment_method_types' => array_values(array_filter(array_map(
            'trim',
            explode(',', (string) env('DOKU_PAYMENT_METHOD_TYPES', '')),
        ))),
    ],
];
