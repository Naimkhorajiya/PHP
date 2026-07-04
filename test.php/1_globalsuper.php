<?php
$x = 5;
$y = 5;

function add()
{ 
    // $z = $x + $y;
    $GLOBALS['z']= $GLOBALS['x']+ $GLOBALS['y'];
}
add();
echo"Addition of two numbers=".$z;
echo"<pre>";
print_r($GLOBALS);

?>