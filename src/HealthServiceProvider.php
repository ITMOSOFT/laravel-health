<?php

namespace ItmoSoft\Health;

use Illuminate\Support\ServiceProvider;
use ItmoSoft\Health\Commands\HealthCheckCommand;
use ItmoSoft\Health\Http\Controllers\HealthController;

class HealthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/health.php', 'health');

        $this->app->singleton(HealthManager::class, fn ($app) => new HealthManager($app));
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/health.php' => config_path('health.php'),
        ], 'health-config');

        if ($this->app->runningInConsole()) {
            $this->commands([HealthCheckCommand::class]);
        }

        if (config('health.endpoint.enabled', false)) {
            $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
        }
    }
}
