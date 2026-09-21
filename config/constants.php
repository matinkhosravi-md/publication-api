<?php
return [
    'IMG_SIZES' => [
        '170*260',
        '80*125',
        '110*170',
        '150*240',
        '100*100',
    ],

    'RATE_RANGE' => [
        1,
        2,
        3,
        4,
        5
    ],

    'field' => [
        "id" => 100,
        'name' => 'همه',
        "meta_name" => "#همه",
        "icon" => null,
    ],

    'deviceActiveSessionLimit' => 1,
    'deviceSessionLimit' => 2,

    'windowsPlayerPrice' => 15000,

    'home_slider' => [
        1 => 15000,
        2 => 12000,
        3 => 10000,
        4 => 8000
    ],

    'home_footer' => 10000,

    'field_category' => 8000,

    'view_cost' => 100,

    'subscription_duration' => [
        'threeMonths' => 90,
        'sixMonths' => 180,
        'twelveMonths' => 365,
    ],
    'RedirectURL' => "https://pnashr.pub/gateway/api/v1/users/payment/verify"
];
