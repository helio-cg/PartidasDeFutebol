<?php

return [
    'key' => env('PIX_KEY'),
    'merchant_name' => env('PIX_MERCHANT_NAME', env('APP_NAME', 'Partidas de Futebol')),
    'merchant_city' => env('PIX_MERCHANT_CITY', 'SAO PAULO'),
    'payer_email' => env('PIX_PAYER_EMAIL'),
];
