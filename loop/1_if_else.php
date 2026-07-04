<?php
date_default_timezone_set('Asia/kolkata');

$t = date (format:"h");
echo "current hour is $t"."<br>";

if ($t < 13)
    echo "Have a good morning!";
elseif ($t < 20)
    {
        echo "goog Afternoon";
    }

    else{
        echo "Good Night ";
    }
    ?>