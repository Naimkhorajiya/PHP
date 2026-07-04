<?php
if(session_status()===PHP_SESSION_NONE)
{
    session_start();
}
$valid_user = "username";
$valid_pass = "123";

//when form is subitted

if($_SERVER["REQUEST_METHOD"] ==="POST")
{
    $username = $_POST["username"];
    $password = $_POST["password"];

    if($username === $valid_user && $password === $valid_pass)
    {
        $_SESSION["username"] = $username;
        //store username in session
        header("Location: welcome.php");
        exit();
    }else {
        $error = "invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login form</title>
</head>
<body>
    <h2>Login</h2>
    <?php
    if(isset($error))echo "<p style='color:red;'>
    $error</p>";
    ?>

    <form method="post" action="">
        <label>username:</label>
        <input type="text" name="username" required><br><br>

        <label>password:</label>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="login">
        
    </form>
</body>
</html>