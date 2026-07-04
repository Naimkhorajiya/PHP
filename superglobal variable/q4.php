<?php 
        if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['name'])) 
            { 
                echo "<h3>GET Method Data:</h3>"; 
                echo "Name: " . htmlspecialchars($_GET['name']) . "<br>"; 
                echo "Email: " . htmlspecialchars($_GET['email']) . "<br>"; 
                echo "<p>GET data is visible in the URL.</p>"; 
            } 
            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['name'])) 
                { 
                    echo "<h3>POST Method Data:</h3>"; 
                    echo "Name: " . htmlspecialchars($_POST['name']) . "<br>"; 
                    echo "Email: " . htmlspecialchars($_POST['email']) . "<br>"; 
                    echo "<p>POST data is hidden (not in the URL).</p>"; 
                }
?>