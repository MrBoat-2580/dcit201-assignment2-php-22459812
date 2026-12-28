<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 4

require_once __DIR__ . "/ReportExporter.php";

class CsvExporter extends ReportExporter {
    private function csvLine(array $values): string {
        $cells = [];
        foreach ($values as $value) {
            $value = (string) $value;
            if (str_contains($value, ",") || str_contains($value, '"') ||
                str_contains($value, "\n") || str_contains($value, "\r")) {
                $value = str_replace('"', '""', $value);
                $value = '"' . $value . '"';
            }
            $cells[] = $value;
        }
        return implode(",", $cells);
    }

    protected function formatHeader(array $columns): string {
        return $this->csvLine($columns);
    }

    protected function formatRow(array $row): string {
        return $this->csvLine($row);
    }

    public function getFileExtension(): string {
        return "csv";
    }
}
