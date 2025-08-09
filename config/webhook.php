<?php

return [
    'mercadopago' => [
        'url' => env('WEBHOOK_MERCADOPAGO_URL', '/webhook/mercadopago'),
        'secret' => env('WEBHOOK_MERCADOPAGO_SECRET', 'fc120eaa7cf40984f45ec1744e6f12c43434047f574628649ed5899e8fc07fbb'),
        'enabled' => env('WEBHOOK_MERCADOPAGO_ENABLED', true),
    ],
]; 