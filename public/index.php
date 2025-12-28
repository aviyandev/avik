<?php
require dirname(__DIR__) . '/vendor/autoload.php';

use Avik\Flow\Http\Request;
use Avik\Pulse\Http\Kernel;

$app = require dirname(__DIR__) . '/bootstrap/app.php';

$request  = Request::capture();
$response = $app->container()->make(Kernel::class)->handle($request);

$response->send();
