<?php
declare(strict_types=1);

// Name: Zechariah Samuel Egyei | Student ID: 22478942 | Question 1

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22478942', 'Zechariah Samuel Egyei');

echo 'Student: ' . $record->getName() . ' (' . $record->studentId . ')' . PHP_EOL;
echo 'Add DCIT 201 (84.5): ' . ($record->addScore('DCIT 201', 84.5) ? 'true' : 'false') . PHP_EOL;
echo 'Add DCIT 203 (76.0): ' . ($record->addScore('DCIT 203', 76.0) ? 'true' : 'false') . PHP_EOL;
echo 'Add MATH 223 (68.0): ' . ($record->addScore('MATH 223', 68.0) ? 'true' : 'false') . PHP_EOL;
echo 'Add CBAS 210 (41.0): ' . ($record->addScore('CBAS 210', 41.0) ? 'true' : 'false') . PHP_EOL;

echo 'Reject score > 100 (DCIT 207, 105): ' . ($record->addScore('DCIT 207', 105.0) ? 'true' : 'false') . PHP_EOL;
echo 'Reject duplicate (DCIT 201, 90): ' . ($record->addScore('DCIT 201', 90.0) ? 'true' : 'false') . PHP_EOL;
echo 'Reject bad code (dcit201, 80): ' . ($record->addScore('dcit201', 80.0) ? 'true' : 'false') . PHP_EOL;

echo 'Course count: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . number_format($record->getAverage(), 2) . PHP_EOL;
echo 'Grade DCIT 201: ' . $record->getGrade('DCIT 201') . PHP_EOL;
echo 'Grade DCIT 203: ' . $record->getGrade('DCIT 203') . PHP_EOL;
echo 'Grade MATH 223: ' . $record->getGrade('MATH 223') . PHP_EOL;
echo 'Grade CBAS 210: ' . $record->getGrade('CBAS 210') . PHP_EOL;
echo 'Grade DCIT 211 (missing): ' . $record->getGrade('DCIT 211') . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught empty name: ' . $e->getMessage() . PHP_EOL;
}

try {
    $privateProp = 'scores';
    $s = $record->$privateProp;
} catch (Error $e) {
    echo 'Caught private $scores access: ' . $e->getMessage() . PHP_EOL;
}

try {
    $readonlyProp = 'studentId';
    $record->$readonlyProp = '99999999';
} catch (Error $e) {
    echo 'Caught readonly $studentId edit: ' . $e->getMessage() . PHP_EOL;
}