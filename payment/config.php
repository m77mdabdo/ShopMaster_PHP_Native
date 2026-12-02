<?php
require_once __DIR__ . '/../config/env.php';

return [
    "client_id" => env('PAYPAL_CLIENT_ID'),
    "client_secret" => env('PAYPAL_CLIENT_SECRET'),
    "sandbox" => env('PAYPAL_SANDBOX', true),
];
