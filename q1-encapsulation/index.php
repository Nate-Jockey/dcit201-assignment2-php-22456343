<?php

require_once "StudentRecord.php";

try {

    $student = new StudentRecord("22456343", "Anthony Sean");

    echo "<h2>Student Academic Record</h2>";

    echo "Student ID: " . $student->studentId . "<br>";
    echo "Student Name: " . $student->getName() . "<br><br>";

    echo "<h3>Adding Scores</h3>";

    echo "DCIT 201: ";
    var_dump($student->addScore("DCIT 201", 85));

    echo "<br>DCIT 202: ";
    var_dump($student->addScore("DCIT 202", 76));

    echo "<br>DCIT 203: ";
    var_dump($student->addScore("DCIT 203", 68));

    echo "<br><br>Score above 100: ";
    var_dump($student->addScore("DCIT 204", 110));

    echo "<br>Duplicate course: ";
    var_dump($student->addScore("DCIT 201", 90));

    echo "<br>Bad course code: ";
    var_dump($student->addScore("dcit 205", 80));

    echo "<h3>Academic Summary</h3>";

    echo "Number of courses: " . $student->getCourseCount() . "<br>";
    echo "Average score: " . $student->getAverage() . "<br>";

    echo "<h3>Course Grades</h3>";

    echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "<br>";
    echo "DCIT 202 Grade: " . $student->getGrade("DCIT 202") . "<br>";
    echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "<br>";
    echo "DCIT 205 Grade: " . $student->getGrade("DCIT 205") . "<br>";

    echo "<h3>Testing Encapsulation</h3>";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Empty name rejected: " . $e->getMessage() . "<br>";
    }

    try {
        $student->scores["DCIT 205"] = 90;
    } catch (Error $e) {
        echo "Private scores protected: " . $e->getMessage() . "<br>";
    }

    try {
        $student->studentId = "12345678";
    } catch (Error $e) {
        echo "Readonly student ID protected: " . $e->getMessage() . "<br>";
    }

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage();
}