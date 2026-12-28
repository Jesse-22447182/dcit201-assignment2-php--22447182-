<?php

declare(strict_types=1);

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return '# ' . $this->title . PHP_EOL . implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            static fn(mixed $value): string => '"' . str_replace('"', '""', (string) $value) . '"',
            array_values($row)
        ));
    }

    protected function formatFooter(int $count): string
    {
        return "Total records: {$count} | " . $this->stamp($this->date);
    }
}