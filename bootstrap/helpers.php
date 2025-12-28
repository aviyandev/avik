<?php

use Avik\Ignite\Application;
use Avik\Crate\Container;

if (!function_exists('app')) {
    function app(): Application
    {
        return $GLOBALS['avik_app'];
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

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        return \Avik\Essence\Env\Env::get($key, $default);
    }
}
