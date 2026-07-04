<?php
session_start();

include 'db_connect.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST")
     {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username)) {
        $errors['username'] = "Username is required.";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    }

    if (count($errors) == 0) {

        $stmt = $conn->prepare("SELECT id, username, password_hash FROM users WHERE username = ?");
        $stmt->bind_param("s", $username); 
        
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1)
             {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password_hash']))
                 {
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                header("Location: home.php");
                exit(); 

            }
             else
             {
                $errors['general'] = "Invalid Username or Password.";
            }

        }
         else 
            {
            $errors['general'] = "Invalid Username or Password.";
        }

        $stmt->close();
    }
    
    if (count($errors) > 0) {
        $_SESSION['login_errors'] = $errors;
        header("Location: login.php");
        exit();
    }

    $conn->close();

} 
else
 {
    header("Location: home.php");
    exit();
}
?>