<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db_connect.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST")
     {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $gender = trim($_POST['gender']);
    $mobile = trim($_POST['mobile']);

    if (empty($fullname))
        
        {
        $errors['fullname'] = "Full Name is required.";
    }

    if (empty($username))
         {
        $errors['username'] = "Username is required.";
    }

    if (empty($email))
         {
        $errors['email'] = "Email is required.";
    }
     elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
     {
        $errors['email'] = "Invalid Email format.";
    }

    if (empty($password))
         {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6)
     {
        $errors['password'] = "Password must be at least 6 characters long.";
    }

    if (empty($mobile))
         {
        $errors['mobile'] = "Mobile number is required.";
    } elseif (!preg_match('/^\d{10}$/', $mobile))
     {
        $errors['mobile'] = "Mobile number must be exactly 10 digits.";
    }

    if (empty($gender))
         {
        $errors['gender'] = "Gender is required.";
    }


    if (count($errors) > 0)
         {
        $_SESSION['register_errors'] = $errors;
        header("Location: register.php");
        exit();

    }
     else 
    {
        
        
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (fullname, email, username, password_hash, gender, mobile) VALUES (?, ?, ?, ?, ?, ?)");
        
        if ($stmt === false) 
            {
            $errors['db_error'] = "Database error (prepare failed): " . $conn->error;
            $_SESSION['register_errors'] = $errors;
            header("Location: register.php");
            exit();
        }

        $stmt->bind_param("ssssss", $fullname, $email, $username, $password_hash, $gender, $mobile);

        if ($stmt->execute())
            {
            header("Location: login.php?registration=success");
            exit();

        } else
         {
            if ($conn->errno == 1062) 
                { 
                $errors['username'] = "Username already exists.";
            } else {
                $errors['db_error'] = "Registration failed: " . $stmt->error;
            }
            
            $_SESSION['register_errors'] = $errors;
            header("Location: register.php");
            exit();
        }

        $stmt->close();
        $conn->close();
    }

} else 
{
    header("Location: register.php");
    exit();
}
?>