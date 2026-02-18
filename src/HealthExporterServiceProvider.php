<?php

namespace FoxenDigital\HealthExporter;

use FoxenDigital\HealthExporter\Contracts\Exportable;
use FoxenDigital\HealthExporter\Services\HealthExporter;
use Illuminate\Support\ServiceProvider;

class HealthExporterServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/health-exporter.php',
            'health-exporter'
        );

        $this->app->singleton('health-exporter', function ($app) {
            return new HealthExporter(
                $app->make('config')->get('health-exporter')
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/health-exporter.php' => config_path('health-exporter.php'),
        ], 'config');
    }
}
