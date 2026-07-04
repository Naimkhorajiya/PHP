<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method = "post">
        Enter Number to find factorial : <input typr="number"
        name="number"> 
        <input type="submit" name="submit">
        <br>
</form>
<?php
if($_POST)
{
    $number=$_POST['number'];
    $fact=1;
    for($x=$number;$x>=1;$x--)
    {
        $fact=$fact*$x;
    }
    echo "Factorial of $number is $fact";
}
?>
</body>
</html>