<?php

// Senanu Yao Folikumah
// 22490587
// Question 4: Abstraction

declare(strict_types=1);
require_once "Exportable.php";
require_once "Timestampable.php";
require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";

$studentScores = [
    ["name" => "Ama", "lab1" => 60, "lab2" => 70, "assignment1" => 80, "assignment2" => 93],
    ["name" => "Kofi", "lab1" => 78, "lab2" => 77, "assignment1" => 90, "assignment2" => 75],
    ["name" => "Kojo", "lab1" => 69, "lab2" => 88, "assignment1" => 80, "assignment2" => 54],
];

$csv = new CsvExporter("Grades", "2026-12-28");
$md = new MarkdownExporter("Grades", "2026-12-28");

echo $csv->export($studentScores) . "\n\n\n";
echo $md->export($studentScores) . "\n\n";

echo "Save report as CSV: " . saveReport($csv, $studentScores, "csv-grades") . "\n";
echo "Save report as Markdown: " . saveReport($md, $studentScores, "md-grades") . "\n";


try {
    $invalid = new ReportExporter();
} catch (Error $e) {
    echo "Error message: " . $e->getMessage() . "\n";
}