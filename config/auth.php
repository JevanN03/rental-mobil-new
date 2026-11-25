<?php

return [

    /* Metode autentikasi dan pengaturan ulang kata sandi bawaan. */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /* Metode untuk mengenali pengguna pada setiap permintaan. */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /* Sumber data pengguna untuk pemeriksaan identitas. */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', App\Models\User::class),
        ],

        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /* Penyimpanan token, masa berlaku, dan jeda permintaan tautan pengaturan ulang. */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /* Masa berlaku konfirmasi kata sandi sebelum pengguna perlu memasukkannya kembali. */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
