<?php
// Requirements:
// 1. Create a Student class.
// 2. Add two properties: $name and $age.
// 3. Create a constructor that accepts $name and $age.
// 4. Use $this to assign the values.
// 5. Create a showDetails() method.
// 6. Create two objects with different student names and ages.
// 7. Display both students' details.

class Student {

public $name;
public $age;

public function __construct( $name, $age ) {

    $this->name = $name;
    $this->age = $age;
}

public function showDetails() {
    echo "Name: " . $this->name . "<br>";
    echo "Age: " . $this->age . "<br>";
}
}

$stu1 = new Student("Durga", 20);
$stu2 = new Student("Alice", 22);
$stu1->showDetails();
$stu2->showDetails();

?>
