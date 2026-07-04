<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
    }

    header {
        background-color: #333;
        padding: 10px 0;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    nav {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 30px;
    }

    nav a {
        color: #fff;
        text-decoration: none;
        padding: 10px 15px;
        font-size: 16px;
        transition: background 0.3s ease, color 0.3s ease;
    }

    nav a:hover {
        background-color: #fff;
        color: #333;
        border-radius: 5px;
    }
    
    nav .welcome-msg {
        color: #ddd;
        padding: 10px 15px;
        font-size: 16px;
    }
</style>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>header file</title>
</head>
<body>
    <header>
        <nav>
            <a href="home.php">home</a>
            <a href="about.php">about us</a>
            <a href="contact.php">contact us</a>
            <a href="photo.php">photo gallery</a>
            
            <?php
            if (isset($_SESSION['username'])) {
                echo '<span class="welcome-msg">Welcome, ' . htmlspecialchars($_SESSION['username']) . '</span>';
                echo '<a href="logout.php">Logout</a>';
            } else {
                echo '<a href="login.php">Login</a>';
                echo '<a href="register.php">Register</a>';
            }
            ?>
        
        </nav>
    </header>
</body>
</html>