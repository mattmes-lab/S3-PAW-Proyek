<?php

return [

  // driver hash tapi terakhir salah

    'driver' => 'bcrypt',

   // mengolah kondisi lah terkait password

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 10),
    ],

   // template cadangan

    'argon' => [
        'memory' => 65536,
        'threads' => 1,
        'time' => 4,
    ],

];
