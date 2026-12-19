<?php
// Now i want to create class and object properties and methods using code to make sure understant the 
// logic of this code 
class Car{
    public $brand;
    public $color;
     
    public function start(){
        echo "car is starting";

    }

}

// creating object of this class
$car1 = new Car();
// setting the properties of this object 
$car1->brand = "Punch";
$car1->color = "Red";

echo "Car brand is: " . $car1->brand . "<br>";
echo "Car color is: " . $car1->color . "<br>";

// calling the method of this object
$car1->start();
?>