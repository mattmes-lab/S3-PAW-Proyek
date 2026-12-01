<?php

use Laravel\Sanctum\Sanctum;

return [
// state domain

    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
        '%s%s',
        'localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1',
        Sanctum::currentApplicationUrlWithPort()
    ))),

// autentikasi penjagaan kembali
    'guard' => ['web'],

    // menit kesalahan

    'expiration' => null,

    // kustmoisasi middle selama pergantian

    'middleware' => [
        'verify_csrf_token' => App\Http\Middleware\VerifyCsrfToken::class,
        'encrypt_cookies' => App\Http\Middleware\EncryptCookies::class,
    ],

];
