<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 1

class StudentRecord {
    private array $scores = [];

    public function __construct(public readonly string $studentId, private string $name) {
        if (strlen($studentId) !== 8 || !ctype_digit($studentId)) {
            throw new InvalidArgumentException("Invalid student ID");
        }
        $this->setName($name);
    }

    public function setName(string $name): void {
        $name = trim($name);
        if ($name === "") {
            throw new InvalidArgumentException("Name cannot be empty");
        }
        $this->name = $name;
    }

    public function getName(): string {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool {
        if (strlen($courseCode) !== 8) {
            return false;
        }
        $letters = substr($courseCode, 0, 4);
        $space = $courseCode[4];
        $digits = substr($courseCode, 5, 3);
        if (!ctype_upper($letters) || $space !== " " || !ctype_digit($digits)) {
            return false;
        }
        if (!is_finite($score) || $score < 0 || $score > 100) {
            return false;
        }
        if (isset($this->scores[$courseCode])) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float {
        if (isset($this->scores[$courseCode])) {
            return $this->scores[$courseCode];
        }
        return null;
    }

    public function getCourseCount(): int {
        return count($this->scores);
    }

    public function getAverage(): float {
        $count = $this->getCourseCount();
        if ($count === 0) {
            return 0;
        }
        $total = 0;
        foreach ($this->scores as $score) {
            $total = $total + $score;
        }
        $average = $total / $count;
        return round($average, 2);
    }

    public function getGrade(string $courseCode): string {
        $score = $this->getScore($courseCode);
        if ($score === null) {
            return "N/A";
        }
        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F"
        };
    }
}
