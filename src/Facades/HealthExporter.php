<?php

namespace FoxenDigital\HealthExporter\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \FoxenDigital\HealthExporter\Services\HealthExporter fromDate(\DateTime|string $date)
 * @method static \FoxenDigital\HealthExporter\Services\HealthExporter toDate(\DateTime|string $date)
 * @method static \FoxenDigital\HealthExporter\Services\HealthExporter forUser(int $userId)
 * @method static \FoxenDigital\HealthExporter\Services\HealthExporter addMetric(string $name, callable $callback)
 * @method static array exportToJson()
 * @method static string exportToCsv()
 * @method static \Symfony\Component\HttpFoundation\StreamedResponse downloadCsv(string $filename = 'health-data.csv')
 * @method static \Symfony\Component\HttpFoundation\StreamedResponse downloadJson(string $filename = 'health-data.json')
 *
 * @see \FoxenDigital\HealthExporter\Services\HealthExporter
 */
class HealthExporter extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'health-exporter';
    }
}
