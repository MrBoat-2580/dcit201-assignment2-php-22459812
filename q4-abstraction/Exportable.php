<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 4

interface Exportable {
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
