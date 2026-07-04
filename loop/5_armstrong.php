

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        Enter a number for amstrong:<input type="number" name="number">
        <input type="submit" value="submit">
    </form>
    <?php
    if($_POST)
    {
        $number=$_POST['number'];
        $x=$number;
        $sum=0;
        while($x!=0)
        {
            $digit=$x%10;
            $sum=$sum+($digit*$digit*$digit);
            $x=$x/10;
        }
        if($sum==$number)
        {
            echo"$number is armstong";
        }
        else{
            echo "$number is not armstong";
        }
    }

?>