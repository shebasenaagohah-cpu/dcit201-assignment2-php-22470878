<?php
// Name:Sheba sena Agogah
// Student ID: 22470878
// Question 1: Encapsulation

declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

$record = new StudentRecord("22442322", "Nissi Bondzie");

var_dump($record->addScore("DCIT 201", 85));   // true
var_dump($record->addScore("MATH 223", 72.5)); // true
var_dump($record->addScore("STAT 221", 64));   // true
var_dump($record->addScore("STAT 223", 105));  // false: above 100
var_dump($record->addScore("DCIT 201", 90));   // false: duplicate
var_dump($record->addScore("dcit201", 50));    // false: bad code

echo "Courses: " . $record->getCourseCount() . PHP_EOL;
echo "Average: " . $record->getAverage() . PHP_EOL;

foreach (["DCIT 201", "MATH 223", "STAT 221", "DCIT 203"] as $code) {
    echo "$code: " . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord("123", "Test");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = "11111111";
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}