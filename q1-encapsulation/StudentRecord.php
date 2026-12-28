<?php
declare(strict_types=1);
// Name: Solomon Mawuli Otsyina | Student ID: 22454568 | Question 1 (Encapsulation)

class StudentRecord
{
    /** @var array<string, float> course code => score */
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name,
    ) {
        // \z = true end of string (plain $ would allow a trailing newline)
        if (!preg_match('/^\d{8}\z/', $studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }
        $this->setName($name); // reuse the validation + trimming
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // 4 capital letters, a space, 3 digits
        if (!preg_match('/^[A-Z]{4} \d{3}\z/', $courseCode)) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (array_key_exists($courseCode, $this->scores)) {
            return false; // already added
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);
        if ($score === null) {
            return 'N/A';
        }
        // match(true) lets us use comparisons; works for decimals like 79.5 too
        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default      => 'F',
        };
    }
}