<?php
$name = "Abdullah Shahid";  /* this is a statement and it is used to assign a value to a variable */
$age = 20;
echo "Hello World!<br>";  /* this is a command*/
print $name."<br>";  /* this is an expression*/
$x='hello world';
var_dump($x);
$x=10.45;
var_dump($x);
$x=True;
echo"<pre>";
var_dump($x);
echo"</pre>";

$x=array("Volvo", "BMW", "Toyota");
echo"<pre>";
var_dump($x);
echo"</pre>";



function printName()

{
    global $age;
    echo "My name is ". $GLOBALS['name']. "<br>";
    echo "My age is ".$age. "<br>";
    echo "<p7>My age is $age</p7><br>";
}
printName();
?>


<!-- the difference between statment, command and expression is that a statement is a complete instruction that performs an action, a command is a specific type of statement that tells the computer to do something, and an expression is a combination of variables, values, and operators that can be evaluated to produce a result. -->