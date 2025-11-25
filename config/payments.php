<?php
// Payment provider configuration - replace these with your real keys
// For security, keep the secret keys out of version control in production.
return [
    'paystack' => [
        'public_key' => 'pk_test_REPLACE_ME',
        'secret_key' => 'sk_test_REPLACE_ME',
    ],
    'flutterwave' => [
        'public_key' => 'FLWPUBK_TEST-REPLACE_ME',
        'secret_key' => 'FLWSECK_TEST-REPLACE_ME',
    ],
    // currency and mode
    'currency' => 'NGN',
    'mode' => 'test', // 'live' in production
];
