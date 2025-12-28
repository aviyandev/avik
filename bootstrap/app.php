<?php
require dirname(__DIR__) . '/vendor/autoload.php';
require __DIR__ . '/helpers.php';

use Avik\Ignite\Application;
use Avik\Ignite\Bootstrap\{
    LoadEnvironment,
    LoadConfiguration,
    RegisterProviders,
    BootProviders
};
use App\Providers\AppServiceProvider;
use Avik\Pulse\PulseServiceProvider;

$app = new Application(dirname(__DIR__));

$GLOBALS['avik_app'] = $app; // 🔑 expose app globally

(new LoadEnvironment())->bootstrap($app);
(new LoadConfiguration())->bootstrap($app);

(new RegisterProviders())->bootstrap($app);

(new BootProviders())->bootstrap($app);

return $app;
