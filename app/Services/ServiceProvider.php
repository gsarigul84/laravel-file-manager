<?php

namespace App\Services;

use Illuminate\Support\ServiceProvider as BaseServiceProvider;

/**
 * Service Provider for application services
 */
class ServiceProvider extends BaseServiceProvider
{
    /**
     * Register services
     */
    public function register(): void
    {
        // Register Configuration Service as singleton
        $this->app->singleton(ConfigurationService::class, function ($app) {
            return new ConfigurationService();
        });

        // Register File System Service as singleton
        $this->app->singleton(FileSystemService::class, function ($app) {
            return new FileSystemService($app->make(ConfigurationService::class));
        });

        // Register Icon Service as singleton
        $this->app->singleton(IconService::class, function ($app) {
            return new IconService();
        });
    }

    /**
     * Bootstrap services
     */
    public function boot(): void
    {
        //
    }
}