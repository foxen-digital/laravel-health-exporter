<?php

namespace FoxenDigital\HealthExporter\Formatters;

use Illuminate\Support\Collection;

class CsvFormatter
{
    protected Collection $data;

    public function __construct(Collection $data)
    {
        $this->data = $data;
    }

    public function format(): string
    {
        $output = [];

        // Add header
        $output[] = $this->generateHeader();

        // Add data rows
        foreach ($this->data as $metricName => $metricData) {
            if (isset($metricData['entries'])) {
                foreach ($metricData['entries'] as $entry) {
                    $output[] = $this->formatRow($metricName, $entry);
                }
            } else {
                $output[] = $this->formatRow($metricName, $metricData);
            }
        }

        return implode("\n", $output);
    }

    protected function generateHeader(): string
    {
        return 'metric,date,value,unit,notes';
    }

    protected function formatRow(string $metric, array $data): string
    {
        $date = $data['date'] ?? $data['measured_at'] ?? '';
        $value = $data['value'] ?? $data['glucose_mmol_l'] ?? $data['weight_kg'] ?? '';
        $unit = $data['unit'] ?? '';
        $notes = $data['notes'] ?? '';

        return sprintf(
            '%s,%s,%s,%s,%s',
            $this->escapeCsv($metric),
            $this->escapeCsv($date),
            $this->escapeCsv($value),
            $this->escapeCsv($unit),
            $this->escapeCsv($notes)
        );
    }

    protected function escapeCsv(string $value): string
    {
        if (strpos($value, ',') !== false || strpos($value, '"') !== false) {
            return '"' . str_replace('"', '""', $value) . '"';
        }
        return $value;
    }
}
