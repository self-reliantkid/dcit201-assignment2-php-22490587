<?php
// Senanu Yao Folikumah
// 22490587
// Question 1: Encapsulation

declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(public readonly string $studentId, private string $name)
    {
        if (!preg_match('/^[0-9]{8}$/', $this->studentId)) {
            throw new InvalidArgumentException("Student ID should be exactly 8 digits");
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $nameTrim = trim($name);
        if ($nameTrim === "") {
            throw new InvalidArgumentException("Name is empty");
        }
        $this->name = $nameTrim;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool {
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/', $courseCode) || ($score < 0 || $score > 100) || array_key_exists($courseCode, $this->scores)) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int {
        return count($this->scores);
    }

    public function getAverage(): float {
        if ($this->scores === []) {
            return 0;
        }
        $average = array_sum($this->scores) / $this->getCourseCount();
        return round($average, 2);
    }

    public function getGrade(string $courseCode): string {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return "N/A";
        }

        $grade = match(true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F",
        };

        return $grade;
    }
}