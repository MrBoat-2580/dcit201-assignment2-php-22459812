<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 4

require_once __DIR__ . "/Exportable.php";
require_once __DIR__ . "/Timestampable.php";

abstract class ReportExporter implements Exportable {
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date) {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string {
        return "Records: " . $count . "\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string {
        $columns = [];
        if (count($rows) > 0) {
            $columns = array_keys($rows[0]);
        }
        $report = $this->formatHeader($columns) . "\n";
        foreach ($rows as $row) {
            $orderedRow = [];
            foreach ($columns as $column) {
                if (isset($row[$column])) {
                    $orderedRow[] = $row[$column];
                } else {
                    $orderedRow[] = "";
                }
            }
            $report .= $this->formatRow($orderedRow) . "\n";
        }
        return $report . $this->formatFooter(count($rows)) . "\n";
    }
}
