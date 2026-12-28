<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 4

trait Timestampable {
    public function stamp(string $date): string {
        return "Generated on " . $date;
    }
}
