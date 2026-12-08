<?php

return [
    'login' => [
        'enabled' => (bool) env('DEMO_LOGIN_ENABLED', false),
        'email' => env('DEMO_LOGIN_EMAIL'),
        'password' => env('DEMO_LOGIN_PASSWORD'),
    ],
];
