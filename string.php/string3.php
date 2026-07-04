<?php

date_default_timezone_set('asia/kolkata');
$t = date("H");
echo "current hours is $t"."<br>";
if($t<13)
    echo "Have a good morning! ";
elseif($t<20)
{
    echo "Good Afternoon";
}
else{
    echo "Good Nigh";

}
?>