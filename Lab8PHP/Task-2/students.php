<?php

$students = [
    101 => [
        "name" => "Ali Hassan",
        "age" => 23,
        "department" => "Computer Science",
        "cgpa" => 3.8
    ],

    102 => [
        "name" => "Abdullah Zeeshan",
        "age" => 23,
        "department" => "Computer Science",
        "cgpa" => 3.5
    ],

    103 => [
        "name" => "M Subhan",
        "age" => 21,
        "department" => "Computer Science",
        "cgpa" => 3.6
    ]
];

echo "<h2>Student Result Management System</h2>";

foreach ($students as $id => $student) {

    echo "ID: " . $id . "<br>";
    echo "Name: " . $student["name"] . "<br>";
    echo "Age: " . $student["age"] . "<br>";
    echo "Department: " . $student["department"] . "<br>";
    echo "CGPA: " . $student["cgpa"] . "<br>";

    if ($student["cgpa"] >= 3.5) {
        echo "Status: Excellent";
    } elseif ($student["cgpa"] >= 3.0) {
        echo "Status: Good";
    } else {
        echo "Status: Average";
    }

    echo "<hr>";
}

echo "Total Students: " . count($students) . "<br>";

unset($students[102]);

echo "Student 102 Deleted.<br>";

echo "Remaining Students: " . count($students);
