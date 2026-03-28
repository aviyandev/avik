<?php

declare(strict_types=1);

use Avik\Ignite\Application;
use Avik\Crate\Container;

if (!function_exists('app')) {
    function app(?string $abstract = null): mixed
    {
        $app = $GLOBALS['avik_app'] ?? null;

        if (!$app) {
            throw new RuntimeException('Application has not been bootstrapped yet.');
        }

        return $abstract ? $app->make($abstract) : $app;
    }
}

if (!function_exists('container')) {
    function container(): Container
    {
        return app()->container();
    }
}

if (!function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        return app()->basePath($path);
    }
}

if (!function_exists('view')) {
    function view(string $view, array $data = []): string
    {
        return app('view')->make($view, $data)->render();
    }
}