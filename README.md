# Laravel Health Exporter

A Laravel package for exporting health and fitness data to CSV and JSON formats. Perfect for applications tracking weight, measurements, activity data, or any health-related metrics.

## Installation

Install via Composer:

```bash
composer require foxen-digital/laravel-health-exporter
```

Publish the configuration file:

```bash
php artisan vendor:publish --tag=config --provider="FoxenDigital\\HealthExporter\\HealthExporterServiceProvider"
```

## Basic Usage

### Export Health Metrics

```php
use FoxenDigital\HealthExporter\Facades\HealthExporter;

// Export specific user's health data
$json = HealthExporter::forUser(auth()->id())
    ->fromDate('2026-01-01')
    ->toDate('2026-02-18')
    ->addMetric('weight', function ($userId, $from, $to) {
        return HealthMetric::where('user_id', $userId)
            ->whereBetween('metric_date', [$from, $to])
            ->whereNotNull('weight_kg')
            ->get()
            ->map(fn($m) => [
                'date' => $m->metric_date->format('Y-m-d'),
                'value' => $m->weight_kg,
                'unit' => 'kg',
            ])
            ->toArray();
    })
    ->addMetric('walking', function ($userId, $from, $to) {
        return HealthMetric::where('user_id', $userId)
            ->whereBetween('metric_date', [$from, $to])
            ->whereNotNull('walking_miles')
            ->get()
            ->map(fn($m) => [
                'date' => $m->metric_date->format('Y-m-d'),
                'value' => $m->walking_miles,
                'unit' => 'miles',
            ])
            ->toArray();
    })
    ->exportToJson();
```

### Export to CSV

```php
$csv = HealthExporter::forUser(auth()->id())
    ->fromDate(now()->subDays(30))
    ->toDate(now())
    ->addMetric('glucose', function ($userId, $from, $to) {
        return GlucoseEntry::where('user_id', $userId)
            ->whereBetween('measured_at', [$from, $to])
            ->get()
            ->map(fn($e) => [
                'date' => $e->measured_at->format('Y-m-d H:i'),
                'value' => $e->glucose_mmol_l,
                'unit' => 'mmol/L',
                'notes' => $e->reading_type,
            ])
            ->toArray();
    })
    ->exportToCsv();
```

### Download as File

```php
// Download CSV
return HealthExporter::forUser(auth()->id())
    ->addMetric('weight', $weightCallback)
    ->downloadCsv('my-health-data.csv');

// Download JSON
return HealthExporter::forUser(auth()->id())
    ->addMetric('weight', $weightCallback)
    ->downloadJson('my-health-data.json');
```

## Using the Exportable Interface

Make your models implement the `Exportable` interface:

```php
use FoxenDigital\HealthExporter\Contracts\Exportable;

class HealthMetric extends Model implements Exportable
{
    public function toExportArray(): array
    {
        return [
            'date' => $this->metric_date->format('Y-m-d'),
            'value' => $this->weight_kg,
            'unit' => 'kg',
            'notes' => $this->notes,
        ];
    }
}
```

Then in your export:

```php
HealthExporter::forUser(auth()->id())
    ->addMetric('weight', function ($userId, $from, $to) {
        return HealthMetric::where('user_id', $userId)
            ->whereBetween('metric_date', [$from, $to])
            ->whereNotNull('weight_kg')
            ->get(); // Returns Collection of Exportable models
    })
    ->exportToJson();
```

## Configuration

The configuration file allows you to customize:

- **Date format**: Default format for dates in exports
- **Default days back**: How far back to export when no date specified
- **CSV delimiter**: Character used to separate CSV fields

## Use Cases

### 1. GP/Medical Appointments
Export health data to share with healthcare providers:

```php
return HealthExporter::forUser(auth()->id())
    ->fromDate(now()->subMonths(3))
    ->addMetric('glucose', $glucoseCallback)
    ->addMetric('weight', $weightCallback)
    ->downloadPdf('health-report.pdf');
```

### 2. Data Backup
Regular automated backups of health data:

```php
// In a scheduled command
$backup = HealthExporter::forUser($user->id)
    ->addMetric('all_metrics', $allMetricsCallback)
    ->exportToJson();

Storage::put("backups/{$user->id}/health-" . now()->format('Y-m-d') . ".json", json_encode($backup));
```

### 3. Integration with Other Apps
Export data for import into other health applications:

```php
$csv = HealthExporter::forUser(auth()->id())
    ->fromDate(now()->subYear())
    ->addMetric('weight', $weightCallback)
    ->exportToCsv();

// Import into MyFitnessPal, Cronometer, etc.
```

## Data Transformation Hooks

Transform data before export:

```php
HealthExporter::addMetric('weight', function ($userId, $from, $to) {
    $metrics = HealthMetric::where('user_id', $userId)
        ->whereBetween('metric_date', [$from, $to])
        ->whereNotNull('weight_kg')
        ->get();

    // Transform: convert kg to lbs
    return $metrics->map(fn($m) => [
        'date' => $m->metric_date->format('Y-m-d'),
        'value' => round($m->weight_kg * 2.20462, 2),
        'unit' => 'lbs',
    ])->toArray();
});
```

## Testing

```bash
composer test
```

## Contributing

Contributions are welcome! Please see our [Contributing Guide](CONTRIBUTING.md) for details.

## License

The MIT License (MIT). See [License File](LICENSE.md) for more information.

## About Foxen Digital

This package is maintained by [Foxen Digital](https://foxendigital.co.uk), a UK-based web development agency specialising in Laravel, Vue.js, and health tech applications.
