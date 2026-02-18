<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Date Format
    |--------------------------------------------------------------------------
    |
    | This value determines the default date format for exported data.
    |
    */
    'date_format' => env('HEALTH_EXPORT_DATE_FORMAT', 'Y-m-d'),

    /*
    |--------------------------------------------------------------------------
    | Default Date Range
    |--------------------------------------------------------------------------
    |
    | When no date range is specified, this determines how far back to export.
    |
    */
    'default_days_back' => env('HEALTH_EXPORT_DAYS_BACK', 30),

    /*
    |--------------------------------------------------------------------------
    | CSV Delimiter
    |--------------------------------------------------------------------------
    |
    | The delimiter to use for CSV exports.
    |
    */
    'csv_delimiter' => env('HEALTH_EXPORT_CSV_DELIMITER', ','),
];
