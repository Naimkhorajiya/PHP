<?php

$student= array
    (array("krina","Btech student",18),
    array("Niva","Madical student",13),
    array("Meena","school student",6),
    array("priya","school student",15)
    );

    for($i=0; $i<4; $i++)
    {
        echo "student-".$i;
        echo"<ul>";
        for($j=0; $j<3; $j++)
        {
            echo"<li>".$student[$i][$j]."</li>";
        }

        echo"</ul>";
    } ?>