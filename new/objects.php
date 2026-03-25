<?php
class Car {
    // Properties
    public $color;
    public $model;

    // Methods
    public function drive() {
        return "The " . $this->color . " car is driving!";
    }
}
$myCar = new Car(); 
$myCar->color = "Red";
$myCar->model = "Toyota";

echo $myCar->drive(); // Output: The Red car is driving!
?>