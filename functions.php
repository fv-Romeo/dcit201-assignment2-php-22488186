<?php
declare(strict_types=1);

// Fafanyo Romeo Vuvla 22488186 q4-abstraction

require_once 'Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $outputFolder = __DIR__ . '/output';

    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    $basename = basename($basename);

    $filePath = $outputFolder . '/'
        . $basename . '.'
        . $e->getFileExtension();

    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filePath;
}
