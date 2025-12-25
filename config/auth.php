<?php

return [

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'personnels'),
    ],

'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'personnels', 
    ],
],


    'providers' => [
    'personnels' => [
        'driver' => 'eloquent',
        'model' => App\Models\Personnel::class,
    ],

    ],

 
    'passwords' => [
    'personnels' => [
        'provider' => 'personnels',
        'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
        'expire' => 60,
        'throttle' => 60,
    ],
],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
