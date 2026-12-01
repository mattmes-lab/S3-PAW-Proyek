<?php

return [
// autentikasi dasar untuk ceck aman salahnya

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    // minta autentikasi menjaga kalau tetap slah

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

   // pengguna pendukung

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

// opsi ganti password

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

  // konfirmasi password

    'password_timeout' => 10800,

];
