<?php

return [
    'name'  => env('APP_NAME', 'Avik'),
    'env'   => env('APP_ENV', 'production'),
    'debug' => env('APP_DEBUG', false),
    'url'   => env('APP_URL', 'http://localhost'),

    'providers' => [
        // Core packages
        \Avik\Essence\EssenceServiceProvider::class,
        \Avik\Crate\CrateServiceProvider::class,
        \Avik\Flow\FlowServiceProvider::class,
        \Avik\Path\PathServiceProvider::class,
        \Avik\Canvas\CanvasServiceProvider::class,
        \Avik\Pulse\PulseServiceProvider::class,

        // Application
        \App\Providers\AppServiceProvider::class,
    ],
];