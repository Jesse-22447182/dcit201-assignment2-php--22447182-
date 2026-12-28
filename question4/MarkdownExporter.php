<?php

declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        if ($columns === []) {
            return "# {$this->title}\n\n_No records._";
        }

        $header = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return "# {$this->title}\n\n{$header}\n{$separator}";
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(
            static fn(mixed $value): string => str_replace('|', '\\|', (string) $value),
            array_values($row)
        );

        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\nRecords: {$count} — " . $this->stamp($this->date);
    }
}
