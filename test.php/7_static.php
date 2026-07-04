<?php

function mytest()
{
    static $x=0;
    echo "x = " . $x ."</br>";
    $x++;
}

mytest();
mytest();
mytest();
?>