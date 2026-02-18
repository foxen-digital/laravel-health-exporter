<?php

namespace FoxenDigital\HealthExporter\Contracts;

interface Exportable
{
    /**
     * Convert the model to an exportable array
     */
    public function toExportArray(): array;
}
