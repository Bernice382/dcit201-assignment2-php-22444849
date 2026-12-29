<?php
declare(strict_types=1);

// Name: Bernice Ganyo
// Student ID: 22444849
// Question 4: Abstraction

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            fn($value) => '"' . str_replace('"', '""', (string) $value) . '"',
            array_values($row)
        ));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
