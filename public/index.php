<?php

use Avik\Flow\Http\Request;
use Avik\Pulse\Http\Kernel;

$app = require dirname(__DIR__) . '/bootstrap/app.php';

$request = Request::capture();

/** @var Kernel $kernel */
$kernel = $app->container()->make(Kernel::class);

$response = $kernel->handle($request);

$response->send();

// Optional: Clean termination
$kernel->terminate($request, $response);