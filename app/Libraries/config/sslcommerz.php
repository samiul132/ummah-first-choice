<?php

return [
    'store_id' => env('SSLCZ_STORE_ID'),
    'store_password' => env('SSLCZ_STORE_PASSWD'),
    'sandbox' => env('SSLCZ_SANDBOX', true),
    
    'apiDomain' => env('SSLCZ_SANDBOX', true) 
        ? 'https://sandbox.sslcommerz.com' 
        : 'https://securepay.sslcommerz.com',
    
    'apiUrl' => [
        'make_payment' => '/gwprocess/v4/api.php',
        'transaction_status' => '/validator/api/merchantTransIDvalidationAPI.php',
        'order_validate' => '/validator/api/validationserverAPI.php',
        'refund_payment' => '/validator/api/refund-api.php',
        'refund_status' => '/validator/api/refund_status_api.php',
    ],
    
    'connect_from_localhost' => true,
    'verify_hash' => true,
    
    'projectPath' => env('APP_URL'),
    'success_url' => 'success',
    'failed_url' => 'fail',
    'cancel_url' => 'cancel',
    'ipn_url' => 'ipn',
];