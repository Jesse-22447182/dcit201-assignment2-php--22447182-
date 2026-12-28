<?php

declare(strict_types=1);

require_once 'StudentRecord.php';

$record = new StudentRecord('12345678', 'Ama Mensah');

var_dump($record->addScore('DCIT 201', 82.5)); // true
var_dump($record->addScore('DCIT 203', 105.0)); // false (above 100)
var_dump($record->addScore('DCIT 201', 70.0)); // false (duplicate)
var_dump($record->addScore('dcit201', 75.0)); // false (bad format)

$record->addScore('MATH 223', 67.0);
$record->addScore('STAT 221', 48.0);

echo 'Count: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
echo 'DCIT 201 Grade: ' . $record->getGrade('DCIT 201') . PHP_EOL;
echo 'MATH 223 Grade: ' . $record->getGrade('MATH 223') . PHP_EOL;
echo 'STAT 221 Grade: ' . $record->getGrade('STAT 221') . PHP_EOL;
echo 'CSCD 201 Grade: ' . $record->getGrade('CSCD 201') . PHP_EOL;


try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Name error: ' . $e->getMessage() . PHP_EOL;
}


try {
    new StudentRecord('12345', 'Kofi Boateng');
} catch (InvalidArgumentException $e) {
    echo 'ID error: ' . $e->getMessage() . PHP_EOL;
}
