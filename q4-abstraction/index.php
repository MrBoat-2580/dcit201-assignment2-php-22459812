<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 4

require_once __DIR__ . "/CsvExporter.php";
require_once __DIR__ . "/MarkdownExporter.php";
require_once __DIR__ . "/saveReport.php";

$rows = [
    ['Name' => 'Ama Mensah', 'ID' => '11012345', 'Score' => 18],
    ['Name' => 'Kofi Owusu', 'ID' => '11023456', 'Score' => 15],
    ['Name' => 'Efua Boateng', 'ID' => '11034567', 'Score' => 19]
];

$csv = new CsvExporter('Lab Scores', '2026-12-28');
$markdown = new MarkdownExporter('Lab Scores', '2026-12-28');


echo $csv->export($rows) . "\n";
echo $markdown->export($rows) . "\n";


echo saveReport($csv, $rows, 'scores') . "\n";
echo saveReport($markdown, $rows, 'scores') . "\n";


try {
    $report = new ReportExporter('Lab Scores', '2026-12-28');
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}