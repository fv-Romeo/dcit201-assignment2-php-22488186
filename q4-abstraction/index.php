<?php
declare(strict_types=1);

// Fafanyo Romeo Vuvla 22488186 q4-abstraction

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'functions.php';

echo "STUDENT SCORES REPORT\n";
echo "---------------------\n";

// Student records
$rows = [
    [
        "Student ID" => "12345678",
        "Name" => "Romeo",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student ID" => "23456789",
        "Name" => "John",
        "Course" => "DCIT 202",
        "Score" => 72
    ],
    [
        "Student ID" => "34567890",
        "Name" => "Mary",
        "Course" => "DCIT 203",
        "Score" => 91
    ]
];

$date = date('Y-m-d');

// Create exporters
$csv = new CsvExporter(
    "Student Scores Report",
    $date
);

$markdown = new MarkdownExporter(
    "Student Scores Report",
    $date
);

// Export CSV
echo "\nCSV REPORT\n";
echo "----------\n";

echo $csv->export($rows) . "\n";

// Export Markdown
echo "\nMARKDOWN REPORT\n";
echo "---------------\n";

echo $markdown->export($rows) . "\n";

// Save both reports
echo "\nSAVING REPORTS\n";

$csvPath = saveReport(
    $csv,
    $rows,
    "student_scores"
);

$markdownPath = saveReport(
    $markdown,
    $rows,
    "student_scores"
);

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n";

// Test abstract class
echo "\nTESTING ABSTRACT CLASS\n";

try {
    $report = new ReportExporter(
        "Test Report",
        $date
    );

} catch (Error $e) {

    echo "Error: " . $e->getMessage() . "\n";
}
