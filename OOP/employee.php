<?php
// Question 1: Employee Management
// Create an Employee class with the following requirements:
// 1. Create two properties: name and salary.
// 2. Create a method called showDetails().
// 3. Create two objects with different employee names and salaries.
// 4. Display both employees' details using the method.

class employee{
    public $name;
    public $salary;

    public function showDetails(){

        echo "Name: " . $this->name . "<br>";
        echo "Salary: " . $this->salary . "<br>";
    }
}

// Creating this object of this class
$emp1 = new employee();

// setting the properties of this object
$emp1->name = "Durga";
$emp1->salary = 5000;

// echo $emp1->name;
// echo $emp1->salary;

$emp1->showDetails();
?>