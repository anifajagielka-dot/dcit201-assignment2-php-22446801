<?php
declare(strict_types=1);
// Jefferson Hammond | 22446801 | Question 1: Encapsulation

require_once 'StudentRecord.php';

$record = new StudentRecord('22446801', 'Jefferson Hammond');

echo "Student: {$record->getName()} ({$record->studentId})\n\n";

echo "Adding valid scores:\n";
var_dump($record->addScore('DCIT 201', 85.5));
var_dump($record->addScore('MATH 223', 72.0));
var_dump($record->addScore('PHYS 241', 64.0));

echo "\nRejecting invalid scores:\n";
echo "Above 100: " . ($record->addScore('STAT 221', 105.0) ? 'Added' : 'Rejected') . "\n";
echo "Duplicate course: " . ($record->addScore('DCIT 201', 90.0) ? 'Added' : 'Rejected') . "\n";
echo "Bad course code: " . ($record->addScore('dcit201', 70.0) ? 'Added' : 'Rejected') . "\n";

echo "\nCourse Count: {$record->getCourseCount()}\n";
echo "Average Score: {$record->getAverage()}\n";
echo "DCIT 201 Grade: {$record->getGrade('DCIT 201')}\n";
echo "MATH 223 Grade: {$record->getGrade('MATH 223')}\n";
echo "PHYS 241 Grade: {$record->getGrade('PHYS 241')}\n";
echo "UNKN 999 Grade: {$record->getGrade('UNKN 999')}\n\n";

echo "Testing restrictions with try/catch:\n";
try {
    $badRecord = new StudentRecord('1234', 'Test Student');
} catch (InvalidArgumentException $e) {
    echo "Invalid student ID rejected: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: {$e->getMessage()}\n";
}

try {
    $test = $record->scores;
} catch (Error $e) {
    echo "Cannot access \$scores: {$e->getMessage()}\n";
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Cannot modify \$studentId: {$e->getMessage()}\n";
}