<?php

namespace App\Providers;

use Avik\Seed\Contracts\ServiceProvider;
use Avik\Canvas\View\Factory;
use Avik\Path\RouteCollection;

final class AppServiceProvider implements ServiceProvider
{
    public function register(): void
    {
        // Register application-specific services
    }

    public function boot(): void {}
}
