<?php
$x=5;   /*global variable*/
function myTest()
{
    $x=10;  /*local variable*/
    echo "varible x is inside function: $x<br>";

}

function myTestTwo()
{
    static $x=20;
    echo "variable x is static variable and obviously is inside the function: $x<br>";
}
echo "variable x is outside the function: $x<br>";
myTest();
myTestTwo();
?>