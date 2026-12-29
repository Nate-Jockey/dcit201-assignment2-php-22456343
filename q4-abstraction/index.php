<?php

require_once "CsvExporter.php";
require_once "MarkdownExporter.php";

// Sample lab scores
$students = [
    [
        "Student ID" => "22456343",
        "Name" => "Anthony Sean",
        "Score" => 85
    ],
    [
        "Student ID" => "22456344",
        "Name" => "John Mensah",
        "Score" => 76
    ],
    [
        "Student ID" => "22456345",
        "Name" => "Mary Ann",
        "Score" => 92
    ]
];

$title = "DCIT 201 Lab Scores";
$date = "2026-12-29";

// Create exporters
$csv = new CsvExporter($title, $date);

$markdown = new MarkdownExporter($title, $date);

// CSV export
echo "<h2>CSV Export</h2>";

echo "<pre>";
echo htmlspecialchars($csv->export($students));
echo "</pre>";

echo "File Extension: ." . $csv->getFileExtension();

// Markdown export
echo "<h2>Markdown Export</h2>";

echo "<pre>";
echo htmlspecialchars($markdown->export($students));
echo "</pre>";

echo "File Extension: ." . $markdown->getFileExtension();
