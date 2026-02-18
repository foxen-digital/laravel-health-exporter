<?php

namespace FoxenDigital\HealthExporter\Formatters;

use Illuminate\Support\Collection;

class JsonFormatter
{
    protected Collection $data;

    public function __construct(Collection $data)
    {
        $this->data = $data;
    }

    public function format(): array
    {
        return [
            'exported_at' => now()->toISOString(),
            'data' => $this->data->toArray(),
        ];
    }
}
