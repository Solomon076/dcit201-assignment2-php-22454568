<?php
declare(strict_types=1);
// Name: Solomon Mawuli Otsyina | Student ID: 22454568 | Question 4 (Abstraction)

require_once __DIR__ . '/Exporters.php';

$rows = [
    ['id' => '10000001', 'name' => 'Ama Mensah',     'score' => 85],
    ['id' => '10000002', 'name' => 'Boateng, Kwame', 'score' => 72.5],
    ['id' => '10000003', 'name' => 'Esi Owusu',      'score' => 91],
    ['id' => '10000004', 'name' => 'Yaw Darko',      'score' => 64],
];

$date = date('Y-m-d');
$exporters = [
    'CSV'      => new CsvExporter('Lab 1 Scores', $date),
    'Markdown' => new MarkdownExporter('Lab 1 Scores', $date),
];

foreach ($exporters as $label => $exporter) {
    echo "=== $label output ===" . PHP_EOL;
    echo $exporter->export($rows) . PHP_EOL;

    $path = saveReport($exporter, $rows, 'lab1-scores');
    echo "Saved to: $path" . PHP_EOL . PHP_EOL;
}

echo "=== Abstract class cannot be instantiated ===" . PHP_EOL;
try {
    $bad = new ReportExporter('Title', $date);
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}