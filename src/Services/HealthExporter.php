<?php

namespace FoxenDigital\HealthExporter\Services;

use Carbon\Carbon;
use FoxenDigital\HealthExporter\Contracts\Exportable;
use FoxenDigital\HealthExporter\Formatters\CsvFormatter;
use FoxenDigital\HealthExporter\Formatters\JsonFormatter;
use Illuminate\Support\Collection;

class HealthExporter
{
    protected ?int $userId = null;
    protected ?Carbon $fromDate = null;
    protected ?Carbon $toDate = null;
    protected array $metrics = [];
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    /**
     * Set the start date for data export
     */
    public function fromDate(Carbon|string $date): self
    {
        $this->fromDate = is_string($date) ? Carbon::parse($date) : $date;
        return $this;
    }

    /**
     * Set the end date for data export
     */
    public function toDate(Carbon|string $date): self
    {
        $this->toDate = is_string($date) ? Carbon::parse($date) : $date;
        return $this;
    }

    /**
     * Set the user ID to export data for
     */
    public function forUser(int $userId): self
    {
        $this->userId = $userId;
        return $this;
    }

    /**
     * Add a custom metric to export
     */
    public function addMetric(string $name, callable $callback): self
    {
        $this->metrics[$name] = $callback;
        return $this;
    }

    /**
     * Export data as JSON
     */
    public function exportToJson(): array
    {
        $data = $this->collectData();
        return (new JsonFormatter($data))->format();
    }

    /**
     * Export data as CSV string
     */
    public function exportToCsv(): string
    {
        $data = $this->collectData();
        return (new CsvFormatter($data))->format();
    }

    /**
     * Download data as CSV file
     */
    public function downloadCsv(string $filename = 'health-data.csv')
    {
        $csv = $this->exportToCsv();

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    /**
     * Download data as JSON file
     */
    public function downloadJson(string $filename = 'health-data.json')
    {
        $data = $this->exportToJson();

        return response()->streamDownload(function () use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT);
        }, $filename, [
            'Content-Type' => 'application/json',
        ]);
    }

    /**
     * Collect all configured metrics data
     */
    protected function collectData(): Collection
    {
        $data = collect();

        foreach ($this->metrics as $name => $callback) {
            $result = $callback($this->userId, $this->fromDate, $this->toDate);

            if ($result instanceof Exportable) {
                $data[$name] = $result->toExportArray();
            } elseif (is_array($result)) {
                $data[$name] = $result;
            }
        }

        return $data;
    }
}
