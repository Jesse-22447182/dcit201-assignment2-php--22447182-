<?php

declare(strict_types=1);

require_once 'Exportable.php';

function saveReport(Exportable $exporter, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';

    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }

    $content = $exporter->export($rows);
    $extension = ltrim($exporter->getFileExtension(), '.');
    $filePath = $outputDir . '/' . $basename . '.' . $extension;

    file_put_contents($filePath, $content . PHP_EOL);

    return $filePath;
}