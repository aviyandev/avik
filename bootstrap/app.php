<?php

require dirname(__DIR__) . '/vendor/autoload.php';

use Avik\Ignite\Application;
use Avik\Ignite\Bootstrap\{
    LoadEnvironment,
    LoadConfiguration,
    RegisterProviders,
    BootProviders
};

$app = new Application(dirname(__DIR__));

// Make app globally accessible via helper
$GLOBALS['avik_app'] = $app;

$app->bootstrapWith([
    LoadEnvironment::class,
    LoadConfiguration::class,
    RegisterProviders::class,
    BootProviders::class,
]);

return $app;