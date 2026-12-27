<?php
declare(strict_types=1);
// Jefferson Hammond | 22446801 | Question 4: Abstraction

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        $escaped = array_map(
            static fn(mixed $value): string => '"' . str_replace('"', '""', (string) $value) . '"',
            array_values($row)
        );
        return implode(',', $escaped);
    }
}