<?php

return [

    // path storagenya

    'paths' => [
        resource_path('views'),
    ],

   // file yang compile tanpa merubah nilai

    'compiled' => env(
        'VIEW_COMPILED_PATH',
        realpath(storage_path('framework/views'))
    ),

];
