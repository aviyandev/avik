<?php

return [
    'name' => env('APP_NAME', 'Avik'),
    'env' => env('APP_ENV', 'production'),
    'debug' => env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),

    'providers' => [
        \Avik\Canvas\CanvasServiceProvider::class,
        \Avik\Path\PathServiceProvider::class,
        \Avik\Flow\FlowServiceProvider::class,
        \Avik\Pulse\PulseServiceProvider::class,
        \App\Providers\AppServiceProvider::class,
    ],
];
