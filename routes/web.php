<?php

use Avik\Path\Router;
use App\Controllers\HomeController;

$router = new Router();

$router->get('/', [HomeController::class, 'index']);

return $router->routes(); // 🔴 THIS WAS MISSING / WRONG BEFORE
