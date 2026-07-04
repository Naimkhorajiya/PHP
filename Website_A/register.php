<?php
include 'header.php';

$errors = [];
if (isset($_SESSION['register_errors'])) {
    $errors = $_SESSION['register_errors'];
    unset($_SESSION['register_errors']);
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
    <title>Register Page</title>
    
    <style>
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

        
        .error-message {
            color: red;
            background-color: #ffebee;
            border: 1px solid red;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .error-message p {
            margin: 5px 0;
            text-align: left;
            color: red;
        }

        .inline-error {
            color: red;
            display: block; 
            margin-top: -10px;
            margin-bottom: 10px; 
            font-size: 0.9em;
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
        .login-container input[type="password"],
        .login-container input[type="email"],
        .login-container select { 
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box; 
        }
        header {
            background-color: #333;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            color: white;
            text-align: center;
            position: fixed;
            width: 100%;
            top: 0%;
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
            margin-bottom: 20px;
        }
        .error-message p {
            margin: 5px 0;
            text-align: left;
            color: red;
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
        <h2>Register</h2>

        <?php
        if (isset($errors['db_error'])) {
            echo '<div class="error-message">';
            echo '<p>' . htmlspecialchars($errors['db_error']) . '</p>';
            echo '</div>';
        }
        ?>

        <div id="form-errors" class="error-message" style="display:none;"></div>

        <form id="register-form" action="register_process.php" method="post">
            
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" >
            <?php display_error($errors, 'fullname'); ?>
            

            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" >
            <?php display_error($errors, 'username'); ?>

            <label for="email">Email</label>
            <input type="text" id="email" name="email" placeholder="Enter your Email" >
            <?php display_error($errors, 'email');  ?>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Minimum 6 characters" >
            <?php display_error($errors, 'password'); ?>
            
            <label for="mobile">Mobile Number</label>
            <input type="text" id="mobile" name="mobile" placeholder="Enter 10-digit number" >
            <?php display_error($errors, 'mobile'); ?>

            <label for="gender">Gender</label>
            <select id="gender" name="gender" >
                <option value="">Select Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
            <?php display_error($errors, 'gender');  ?>

            <input type="submit" value="Register">
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>
<?php include 'footer.php'; ?>