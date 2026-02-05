<?php
/**
 * Laravel package for Datanewton API integration
 *
 * @package   b-ambitions/datanewton-laravel
 * @author    Mikhail Solovian <mikhail.s1990@gmail.com>
 * @copyright 2026 Mikhail Solovian
 * @license   MIT
 */

namespace BAmbitions\Datanewton;

use BAmbitions\Datanewton\Client\DatanewtonClient;
use Illuminate\Support\ServiceProvider;

class DatanewtonServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/config/datanewton.php', 'datanewton'
        );

        $this->app->singleton(DatanewtonClient::class, function ($app) {
            return new DatanewtonClient(
                config('datanewton.api_key'),
                config('datanewton.base_url'),
                config('datanewton.timeout')
            );
        });

        $this->app->alias(DatanewtonClient::class, 'datanewton');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/config/datanewton.php' => config_path('datanewton.php'),
            ], 'datanewton-config');
        }
    }
}