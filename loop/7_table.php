<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        Enter a number to print its table : <input type="number" name="number" required>
        <input type="submit" value="Submit"> <button type="reset"><a href="mult_table.php">Reset</a></button>
        <br>
    </form>
    <?php
        if($_POST){
            $number = $_POST['number'];
            for($x=1; $x<=10; $x++){
                echo "$number x $x = " . ($number * $x) . "<br>";
            }
        }
    ?>
</body>
</html>