<?php
declare(strict_types=1);

// Fafanyo Romeo Vuvla 22488186 q1-encapsulation


require_once 'StudentRecord.php';

$student = new StudentRecord("12345678", "  Romeo Vuvla  ");

echo "STUDENT ACADEMIC RECORD\n";
echo "-----------------------\n";

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Adding valid scores
echo "ADDING SCORES\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("DCIT 202", 76.0));
var_dump($student->addScore("DCIT 203", 68.0));

// Invalid score
echo "\nINVALID SCORE:\n";
var_dump($student->addScore("DCIT 204", 105.0));

// Duplicate course
echo "\nDUPLICATE COURSE:\n";
var_dump($student->addScore("DCIT 201", 90.0));

// Invalid course code
echo "\nINVALID COURSE CODE:\n";
var_dump($student->addScore("dcit 205", 80.0));

// Average and grades
echo "\nACADEMIC RESULTS\n";

echo "Course Count: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n";

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 202 Grade: " . $student->getGrade("DCIT 202") . "\n";
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 204 Grade: " . $student->getGrade("DCIT 204") . "\n";

// Testing empty name
echo "\nTESTING EMPTY NAME:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Testing private scores
echo "\nTESTING PRIVATE SCORES:\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Testing readonly student ID
echo "\nTESTING READONLY STUDENT ID:\n";

try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
