<!DOCTYPE html> 
<html> <head> 
    <title>GET vs POST Form</title> 
</head> 
<body> 

    <h3>Form using GET</h3> 
    <form action="q4.php" method="get"> 
        Name: <input type="text" name="name"><br> 
        Email: <input type="email" name="email"><br> <input type="submit" value="Submit with GET"> </form> 
        <hr> 
        <h3>Form using POST</h3> 
        <form action="display.php" method="post"> 
            Name: <input type="text" name="name"><br> 
            Email: <input type="email" name="email"><br> 
            <input type="submit" value="Submit with POST"> 
        </form> 
    </body> 
</html>