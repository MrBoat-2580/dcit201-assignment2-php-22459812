<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 4

require_once __DIR__ . "/Exportable.php";

function saveReport(Exportable $e, array $rows, string $basename): string {
    if ($basename === "") {
        throw new InvalidArgumentException("Invalid file name");
    }
    for ($i = 0; $i < strlen($basename); $i++) {
        $letter = $basename[$i];
        if (!ctype_alnum($letter) && $letter !== "-" && $letter !== "_") {
            throw new InvalidArgumentException("Invalid file name");
        }
    }
    $folder = __DIR__ . "/output";
    if (!is_dir($folder)) {
        $created = mkdir($folder);
        if (!$created) {
            throw new RuntimeException("Could not create output folder");
        }
    }
    $extension = $e->getFileExtension();
    $path = $folder . "/" . $basename . "." . $extension;
    $report = $e->export($rows);
    $saved = file_put_contents($path, $report);
    if ($saved === false) {
        throw new RuntimeException("Could not save report");
    }
    return $path;
}
