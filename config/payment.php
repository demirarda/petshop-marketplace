<?php

return [
    'default_provider' => 'iyzico',
    
    'iyzico' => [
        'base_url' => 'https://sandbox-api.iyzipay.com/', // Production: https://api.iyzipay.com/
        'api_key' => env('IYZICO_API_KEY', 'sandbox-api-key'),
        'secret_key' => env('IYZICO_SECRET_KEY', 'sandbox-secret-key'),
        'authorization' => 'IYZWS sandbox-api-key:sandbox-secret-key', // Base64 encoded api_key:secret_key
        'is_sandbox' => env('IYZICO_SANDBOX', true)
    ],
    
    'paytr' => [
        'merchant_id' => env('PAYTR_MERCHANT_ID', ''),
        'merchant_key' => env('PAYTR_MERCHANT_KEY', ''),
        'merchant_salt' => env('PAYTR_MERCHANT_SALT', ''),
        'is_sandbox' => env('PAYTR_SANDBOX', true)
    ],
    
    'settings' => [
        'currency' => 'TRY',
        'installment_options' => [1, 2, 3, 6, 9, 12],
        'max_installment' => 12,
        'min_payment_amount' => 1.00,
        'max_payment_amount' => 50000.00,
        'timeout_minutes' => 30,
        'auto_capture' => true
    ]
];
