<?php
class Car {
    // Properties (variables)
    public $make;
    public $model;
    public $year;

    // Methods (functions)
    public function startEngine() 
    {
        echo "Engine started!<br>";
    }

    public function getDetails() 
    {
        echo "Make: ".$this->make." Model: ".$this->model." Year: ".$this->year."<br>";
        return "Make: {$this->make}, Model: {$this->model}, Year: {$this->year}<br>";
    }
}

$car1=new Car();
// Set properties
$car1->make = "Toyota";
$car1->model = "Corolla";
$car1->year = 2020;


$car1->startEngine();
echo $car1->getDetails();

$car2=new Car();

$car2->make = "Honda";
$car2->model = "Civic";
$car2->year = 2020;




$car2->startEngine();
echo $car2->getDetails();

// var_dump($car1);



?>
