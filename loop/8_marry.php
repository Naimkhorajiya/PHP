<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body align="center">
    <?php
    // creaqting a multi-dimensional array 

    $students = array(
        array(
            "name" => "Harshil",
            "age" => 10,
            "grade" => "4th",
            
        ),
        array(
            "name" => "Ayush",
            "age" => 11,
            "grade" => "4th",
        ),
        array(
            "name" => "Ayush",
            "age" => 11,
            "grade" => "4th",
        )
    );

    echo"<center>";
    echo"<h2>student information<h2>";
    echo"<table border = '1'>";
    echo"<tr><th>Name</th><th>Age</th><th>Grande</th></tr>";
    foreach($students as $std)
    {
        echo"<tr>";
        foreach($std as $key => $value) {
            echo"<td>$value</td>";
        }
        echo"</tr>";
    }
    echo"</table>";
    echo"</center>";
    ?>
</body>
</html>