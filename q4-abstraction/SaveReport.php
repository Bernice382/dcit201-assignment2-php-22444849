<?php
declare(strict_types=1);

// Name: Bernice Ganyo
// Student ID: 22444849
// Question 4: Abstraction

require_once 'Exportable.php';

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filename = $basename . '.' . $exporter->getFileExtension();
    $path = $outputDirectory . '/' . $filename;

    file_put_contents($path, $exporter->export($rows));

    return $path;
}
