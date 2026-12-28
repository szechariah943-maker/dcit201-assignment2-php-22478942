<?php
declare(strict_types=1);

// Name: Zechariah Samuel Egyei | Student ID: 22478942 | Question 4

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }

    $filename = $basename . '.' . $e->getFileExtension();
    $fullPath = $outputDir . '/' . $filename;

    file_put_contents($fullPath, $e->export($rows) . PHP_EOL);

    return 'output/' . $filename;
}