<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 4

require_once __DIR__ . "/ReportExporter.php";

class MarkdownExporter extends ReportExporter {
    private function tableLine(array $values): string {
        $cells = [];
        foreach ($values as $value) {
            $cells[] = str_replace("|", "\\|", (string) $value);
        }
        return "| " . implode(" | ", $cells) . " |";
    }

    protected function formatHeader(array $columns): string {
        $heading = "# " . $this->title . "\n\n";
        if (count($columns) === 0) {
            return $heading;
        }
        $separator = [];
        foreach ($columns as $column) {
            $separator[] = "---";
        }
        $header = $this->tableLine($columns);
        $line = $this->tableLine($separator);
        return $heading . $header . "\n" . $line;
    }

    protected function formatRow(array $row): string {
        return $this->tableLine($row);
    }

    protected function formatFooter(int $count): string {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string {
        return "md";
    }
}
