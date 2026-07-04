<?php

 setcookie("c1","browser name",time()+60) //1minute
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cookie in php</title>
</head>
<body>
    <h1>This is my Cookie Php Program</h1>
<?php
if(isset($_COOKIE["c1"])){
    echo"cookie is created with value:
    ".$_COOKIE["c1"];//RETURN COOKIE VLUE
}
else{
    echo"cookie is not set"; 
}
?>
</body>
</html>