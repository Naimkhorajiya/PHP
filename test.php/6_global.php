<?php
$x = 5;
$y = 5;

function add()
{ global $x;
   global $y;
   return $x + $y;
}

echo"$x + $y =" . add() ."";
?>