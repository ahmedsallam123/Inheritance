<?php

require_once "Employee.php";
require_once "Student.php";

$employee = new Employee("Ahmed",25);
$student = new Student("Ali",20);

$employee->showEmployee();

echo "<br>";

$student->showStudent();

?>