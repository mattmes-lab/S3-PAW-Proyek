<?php

use Illuminate\Support\Str;

return [
// sesi driver

    'driver' => env('SESSION_DRIVER', 'file'),
// sesi keseharian

    'lifetime' => env('SESSION_LIFETIME', 120),

    'expire_on_close' => false,

  // sesi enkripsi

    'encrypt' => false,

   // sesi lokasi dimana

    'files' => storage_path('framework/sessions'),

// sesi koneksi database

    'connection' => env('SESSION_CONNECTION'),

// sesi database dari table

    'table' => 'sessions',

   // sesi cache store penyimpanan

    'store' => env('SESSION_STORE'),

 // sesi pengahpusan

    'lottery' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Name
    |--------------------------------------------------------------------------
    |
    | Here you may change the name of the cookie used to identify a session
    | instance by ID. The name specified here will get used every time a
    | new session cookie is created by the framework for every driver.
    |
    */

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug(env('APP_NAME', 'laravel'), '_').'_session'
    ),

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Path
    |--------------------------------------------------------------------------
    |
    | The session cookie path determines the path for which the cookie will
    | be regarded as available. Typically, this will be the root path of
    | your application but you are free to change this when necessary.
    |
    */

    'path' => '/',

    /*
    |--------------------------------------------------------------------------
    | Session Cookie Domain
    |--------------------------------------------------------------------------
    |
    | Here you may change the domain of the cookie used to identify a session
    | in your application. This will determine which domains the cookie is
    | available to in your application. A sensible default has been set.
    |
    */

    'domain' => env('SESSION_DOMAIN'),

  // cookies https pengerjaan 

    'secure' => env('SESSION_SECURE_COOKIE'),

   // akses https

    'http_only' => true,

    // implementasinasi sekitaran cookies

    'same_site' => 'lax',

];
