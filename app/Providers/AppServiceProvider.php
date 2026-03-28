<?php

declare(strict_types=1);

namespace App\Providers;

use Avik\Ignite\Application;
use Avik\Seed\Contracts\ServiceProvider;
use Avik\Path\Router;

final class AppServiceProvider implements ServiceProvider
{
    public function __construct(private Application $app) {}

    public function register(): void
    {
        // Register any app-specific bindings here
    }

    public function boot(): void
    {
        // Load web routes
        $this->loadRoutes();
    }

    private function loadRoutes(): void
    {
        $router = $this->app->make(Router::class);

        $routesPath = $this->app->basePath('routes/web.php');

        if (file_exists($routesPath)) {
            $routeCollection = require $routesPath;

            // Optional: You can merge or replace if needed
            // For now, we assume the file returns the RouteCollection
        }
    }
}