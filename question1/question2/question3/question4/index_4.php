<?php

declare(strict_types=1);

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$rows = [
    ['student' => 'Ama Mensah', 'lab1' => 18, 'lab2' => 19],
    ['student' => 'Kwame Boateng', 'lab1' => 15, 'lab2' => 17],
    ['student' => 'Esi Owusu', 'lab1' => 20, 'lab2' => 18],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$md = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');

echo $csv->export($rows) . PHP_EOL . PHP_EOL;
echo $md->export($rows) . PHP_EOL . PHP_EOL;

$csvPath = saveReport($csv, $rows, 'lab_scores');
$mdPath = saveReport($md, $rows, 'lab_scores');

echo "Saved CSV: {$csvPath}" . PHP_EOL;
echo "Saved MD: {$mdPath}" . PHP_EOL;

// Confirm ReportExporter cannot be instantiated directly
try {
    /** @phpstan-ignore-next-line */
    new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo 'Abstract class error: ' . $e->getMessage() . PHP_EOL;
}