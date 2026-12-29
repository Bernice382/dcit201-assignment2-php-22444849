<?php
declare(strict_types=1);

// Name: Bernice Ganyo
// Student ID: 22444849
// Question 1: Encapsulation

require_once 'StudentRecord.php';

$record = new StudentRecord("22444849", "Bernice Ganyo");

echo "STUDENT ACADEMIC RECORD\n";
echo "=======================\n";

echo "Student ID: " . $record->studentId . "\n";
echo "Student Name: " . $record->getName() . "\n\n";

echo "ADDING SCORES\n";

var_dump($record->addScore("DCIT 201", 85));
var_dump($record->addScore("DCIT 202", 78));
var_dump($record->addScore("DCIT 203", 65));

echo "\nINVALID TESTS\n";

echo "Score above 100: ";
var_dump($record->addScore("DCIT 204", 120));

echo "Duplicate course: ";
var_dump($record->addScore("DCIT 201", 90));

echo "Bad course code: ";
var_dump($record->addScore("dcit201", 70));

echo "\nRESULTS\n";

echo "Course Count: " . $record->getCourseCount() . "\n";
echo "Average: " . $record->getAverage() . "\n";

echo "\nGRADES\n";

echo "DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "DCIT 202: " . $record->getGrade("DCIT 202") . "\n";
echo "DCIT 203: " . $record->getGrade("DCIT 203") . "\n";
echo "DCIT 204: " . $record->getGrade("DCIT 204") . "\n";

echo "\nEMPTY NAME TEST\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

echo "\nPRIVATE SCORES TEST\n";

try {
    var_dump($record->scores);
} catch (Error $e) {
    echo "Rejected: Scores cannot be accessed from outside.\n";
}

echo "\nREADONLY STUDENT ID TEST\n";

try {
    $record->studentId = "12345678";
} catch (Error $e) {
    echo "Rejected: Student ID cannot be changed.\n";
}