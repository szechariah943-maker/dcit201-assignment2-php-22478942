<?php
declare(strict_types=1);

// Name: Zechariah Samuel Egyei | Student ID: 22478942 | Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Ama Mensah', 'Course' => 'DCIT 201', 'Score' => 88],
    ['Student' => 'Kwame Boateng', 'Course' => 'DCIT 201', 'Score' => 76],
    ['Student' => 'Efua Addo', 'Course' => 'DCIT 201', 'Score' => 92],
];

$csv = new CsvExporter('Lab Scores Report', '2026-12-28');
$md = new MarkdownExporter('Lab Scores Report', '2026-12-28');

echo '--- CSV EXPORT ---' . PHP_EOL;
echo $csv->export($rows) . PHP_EOL . PHP_EOL;

echo '--- MARKDOWN EXPORT ---' . PHP_EOL;
echo $md->export($rows) . PHP_EOL . PHP_EOL;

echo 'Saved CSV: ' . saveReport($csv, $rows, 'lab-scores') . PHP_EOL;
echo 'Saved MD: ' . saveReport($md, $rows, 'lab-scores') . PHP_EOL;

try {
    $reflection = new ReflectionClass(ReportExporter::class);
    if (!$reflection->isInstantiable()) {
        throw new Error('Cannot instantiate abstract class ReportExporter');
    }
} catch (Error $e) {
    echo 'Caught abstract instantiation: ' . $e->getMessage() . PHP_EOL;
}