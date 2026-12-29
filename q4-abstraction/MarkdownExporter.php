<?php
declare(strict_types=1);

// Name: Bernice Ganyo
// Student ID: 22444849
// Question 4: Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . "\n\n";
        $output .= "| " . implode(' | ', $columns) . " |\n";
        $output .= "| " . implode(' | ', array_fill(0, count($columns), '---')) . " |";

        return $output;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(' | ', array_values($row)) . " |";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
