<?php
$globalVar = "I'm a global variable";
function testScope() {
$localVar = "I'm a local variable";
echo "Local Variable: $localVar"."<br>";
}
testScope();
echo "Global Variable: $globalVar<br>";
function staticDemo() {
static $count = 0;
$count++;
echo "Static count: $count<br>";
}
echo "<br>Static Variable Example:<br>";
staticDemo(); 
staticDemo(); 
?>
