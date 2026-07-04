<?php
include 'header.php';

$errors = [];
if (isset($_SESSION['login_errors'])) {
    $errors = $_SESSION['login_errors'];
    unset($_SESSION['login_errors']);
}

function display_error($errors, $field_name) {
    if (isset($errors[$field_name])) {
        echo '<small class="inline-error">' . htmlspecialchars($errors[$field_name]) . '</small>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        header {
            background-color: #333;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            color: white;
            text-align: center;
            position: fixed;
            width: 100%;
            top: 0%;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding-top: 60px; 
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            margin: 80px auto;
            background-color: #fff;
            padding: 30px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box; 
        }

        .login-container label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .login-container input[type="submit"] {
            width: 100%;
            background-color: #333;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-container input[type="submit"]:hover {
            background-color: #555;
        }

        .login-container p {
            text-align: center;
            margin-top: 15px;
        }

        .login-container a {
            color: #333;
            text-decoration: none;
        }

        .login-container a:hover {
            text-decoration: underline;
        }
        
        .error-message {
            color: red;
            background-color: #ffebee;
            border: 1px solid red;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .inline-error {
            color: red;
            display: block;
            margin-top: -10px;
            margin-bottom: 10px;
            font-size: 0.9em;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 15px 0; 
            width: 100%;
            bottom: 0;
        }

    </style>
</head>
<body>

    <div class="login-container">
        <h2>Login</h2>

        <?php
        if (isset($errors['general'])) {
            echo '<div class="error-message">' . htmlspecialchars($errors['general']) . '</div>';
        }
        ?>
        
        <form action="login_process.php" method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" >
            <?php display_error($errors, 'username'); ?>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password">
            <?php display_error($errors, 'password'); ?>

            <input type="submit" value="Login">
        </form>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>

</body>
</html>
<?php include 'footer.php'; ?>

