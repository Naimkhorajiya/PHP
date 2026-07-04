<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $name=$_GET['fname'];
    $email=$_GET['email'];
    echo "welcome", $name ,
    "you are successfuly logged in with email",
    $email;
    ?>
</body>
</html>