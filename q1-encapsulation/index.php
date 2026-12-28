<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 1

require_once __DIR__ . "/StudentRecord.php";

function show(string $label, mixed $value): void
{
    echo $label . ': ' . var_export($value, true) . PHP_EOL;
}

foreach (['1101234', '1101234A'] as $badId) {
    try {
        new StudentRecord($badId, 'Test');
    } catch (InvalidArgumentException $e) {
        echo "$badId rejected: {$e->getMessage()}\n";
    }
}

$record = new StudentRecord('11012345', 'Ama');
$record->setName('  Ama Mensah  ');
show('Name', $record->getName());
show('Average with no scores', $record->getAverage());

show('Add DCIT 201', $record->addScore('DCIT 201', 85.5));
show('Add MATH 223', $record->addScore('MATH 223', 77));
show('Add STAT 111', $record->addScore('STAT 111', 62));
show('Score 101', $record->addScore('DCIT 203', 101));
show('Score -1', $record->addScore('DCIT 203', -1));
show('Duplicate course', $record->addScore('DCIT 201', 90));
show('Bad course code', $record->addScore('dcit201', 70));

show('DCIT 201 score', $record->getScore('DCIT 201'));
show('Course count', $record->getCourseCount());
show('Average', $record->getAverage());
foreach (['DCIT 201', 'MATH 223', 'STAT 111', 'UGRC 110'] as $code) {
    show("Grade $code", $record->getGrade($code));
}

$second = new StudentRecord('11023456', 'Kofi Owusu');
foreach ([80, 79.5, 45, 44, 0, 100] as $i => $score) {
    $code = 'TEST 10' . $i;
    $second->addScore($code, $score);
    show("Grade for $score", $second->getGrade($code));
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: {$e->getMessage()}\n";
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}
show('ID is still', $record->studentId);