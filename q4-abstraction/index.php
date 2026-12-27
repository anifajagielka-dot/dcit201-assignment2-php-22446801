<?php
declare(strict_types=1);
// Jefferson Hammond | 22446801 | Question 4: Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

$rows = [
    ['course' => 'DCIT 201', 'score' => 85.5, 'grade' => 'A'],
    ['course' => 'MATH 223', 'score' => 72.0, 'grade' => 'B+'],
    ['course' => 'PHYS 241', 'score' => 64.0, 'grade' => 'C'],
];

$exporters = [
    new CsvExporter('Academic Transcript', '2026-12-27'),
    new MarkdownExporter('Academic Transcript', '2026-12-27'),
];

foreach ($exporters as $exporter) {
    echo "=== Export (.{$exporter->getFileExtension()}) ===\n";
    echo $exporter->export($rows) . "\n\n";
}

$emptyExporter = new CsvExporter('Empty Report', '2026-12-27');
echo "=== Empty Export (.{$emptyExporter->getFileExtension()}) ===\n";
echo $emptyExporter->export([]) . "\n";