<?php
declare(strict_types=1);

// Name: Bernice Ganyo
// Student ID: 22444849
// Question 4: Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'SaveReport.php';

echo "REPORT EXPORT SYSTEM\n";
echo "====================\n\n";

$rows = [
    [
        'Student ID' => '22444849',
        'Name' => 'Bernice Ganyo',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'Student ID' => '22444850',
        'Name' => 'Ama Mensah',
        'Course' => 'DCIT 202',
        'Score' => 78
    ],
    [
        'Student ID' => '22444851',
        'Name' => 'John Mensah',
        'Course' => 'DCIT 203',
        'Score' => 65
    ]
];

$csvExporter = new CsvExporter("Student Academic Report", "2026-12-28");
$markdownExporter = new MarkdownExporter("Student Academic Report", "2026-12-28");

echo "CSV REPORT\n";
echo "==========\n";
echo $csvExporter->export($rows) . "\n\n";

echo "MARKDOWN REPORT\n";
echo "===============\n";
echo $markdownExporter->export($rows) . "\n\n";

echo "SAVING REPORTS\n";
echo "==============\n";

$csvPath = saveReport($csvExporter, $rows, "student-report");
$markdownPath = saveReport($markdownExporter, $rows, "student-report");

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n\n";

echo "ABSTRACT CLASS TEST\n";
echo "===================\n";

try {
    $report = new ReportExporter("Test Report", "2026-12-28");
} catch (Error $error) {
    echo "Rejected: Cannot create an object from an abstract class.\n";
}
