<?php
declare(strict_types=1);
// Name: Solomon Mawuli Otsyina | Student ID: 22454568 | Question 1 (Encapsulation)

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, mixed $value): void
{
    $text = match (true) {
        is_bool($value) => $value ? 'true' : 'false',
        $value === null => 'null',
        default         => (string) $value,
    };
    echo str_pad($label, 42) . ': ' . $text . PHP_EOL;
}

echo "=== Creating record ===" . PHP_EOL;
$student = new StudentRecord('22454568', '  Solomon Mawuli Otsyina  ');
show('Name (trimmed)', $student->getName());
show('Student ID', $student->studentId);

echo PHP_EOL . "=== Valid scores ===" . PHP_EOL;
show('addScore(DCIT 201, 85)', $student->addScore('DCIT 201', 85));
show('addScore(DCIT 203, 72.5)', $student->addScore('DCIT 203', 72.5));
show('addScore(MATH 121, 66)', $student->addScore('MATH 121', 66));
show('addScore(STAT 111, 58)', $student->addScore('STAT 111', 58));
show('addScore(PHYS 101, 40)', $student->addScore('PHYS 101', 40));

echo PHP_EOL . "=== Rejected scores ===" . PHP_EOL;
show('Score above 100 (DCIT 205, 101)', $student->addScore('DCIT 205', 101));
show('Negative score (DCIT 205, -5)', $student->addScore('DCIT 205', -5));
show('Duplicate course (DCIT 201, 90)', $student->addScore('DCIT 201', 90));
show('Bad code "dcit201"', $student->addScore('dcit201', 70));
show('Bad code "DCIT 20"', $student->addScore('DCIT 20', 70));

echo PHP_EOL . "=== Statistics ===" . PHP_EOL;
show('Course count', $student->getCourseCount());
show('Average', $student->getAverage());
show('Score for DCIT 201', $student->getScore('DCIT 201'));
show('Score for ABCD 999 (not added)', $student->getScore('ABCD 999'));

echo PHP_EOL . "=== Grades ===" . PHP_EOL;
foreach (['DCIT 201', 'DCIT 203', 'MATH 121', 'STAT 111', 'PHYS 101', 'ABCD 999'] as $code) {
    show("Grade for $code", $student->getGrade($code));
}

echo PHP_EOL . "=== Empty record average ===" . PHP_EOL;
$empty = new StudentRecord('87654321', 'Kofi Boateng');
show('Average with no scores', $empty->getAverage());

echo PHP_EOL . "=== Things that must fail ===" . PHP_EOL;

try {
    $student->setName('    ');
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('123', 'Bad Id');
} catch (InvalidArgumentException $e) {
    echo "Bad ID rejected: " . $e->getMessage() . PHP_EOL;
}

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Cannot read \$scores: " . $e->getMessage() . PHP_EOL;
}

try {
    $student->studentId = '99999999';
} catch (Error $e) {
    echo "Cannot change \$studentId: " . $e->getMessage() . PHP_EOL;
}