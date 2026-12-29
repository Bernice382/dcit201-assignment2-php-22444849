<?php
declare(strict_types=1);

// Name: Bernice Ganyo
// Student ID: 22444849
// Question 1: Encapsulation

require_once 'StudentRecord.php';

echo "STUDENT ACADEMIC RECORD\n";
echo "=======================\n";

$student = new StudentRecord("22444849", "Bernice Ganyo");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n";

echo "\nADDING SCORES\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 202", 78));
var_dump($student->addScore("DCIT 203", 65));

echo "\nINVALID TESTS\n";

echo "Score above 100: ";
var_dump($student->addScore("DCIT 204", 110));

echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90));

echo "Bad course code: ";
var_dump($student->addScore("dcit201", 80));

echo "\nRESULTS\n";

echo "Course Count: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n";

echo "\nGRADES\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 202: " . $student->getGrade("DCIT 202") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 204: " . $student->getGrade("DCIT 204") . "\n";

echo "\nEMPTY NAME TEST\n";

try {
    $student->setName("");
} catch (InvalidArgumentException $error) {
    echo "Rejected: " . $error->getMessage() . "\n";
}

echo "\nPRIVATE SCORES TEST\n";

try {
    var_dump($student->scores);
} catch (Error $error) {
    echo "Rejected: Scores cannot be accessed from outside.\n";
}

echo "\nREADONLY STUDENT ID TEST\n";

try {
    $student->studentId = "12345678";
} catch (Error $error) {
    echo "Rejected: Student ID cannot be changed.\n";
}
