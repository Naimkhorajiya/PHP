<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <input type="number" name="num1" placeholder="Enter first number" required>
        <input type="number" name="num2" placeholder="Enter second number" required>
        <select name="operation" id="operation">
            <option value="add">Addition</option>
            <option value="sub">Subtraction</option>
            <option value="multi">Multiplication</option>
            <option value="div">Division</option>
        </select>
        <button type="submit">Calculate</button>
    </form>
    <?php
        if($_POST){
            $num1 = $_POST['num1'];
            $num2 = $_POST['num2'];
            $operation = $_POST['operation'];
            $result = calculate($num1,$num2,$operation);
            echo"<div class='result'>Result: $result</div>";
        }
        function add($a,$b){
            return $a + $b;
        }
        function sub($a,$b){
            return $a - $b;
        }
        function multi($a,$b){
            return $a*$b;
        }
        function div($a,$b){
            if($b==0||$a==0){
                return"Error: Divsion by Zero is not possible";
            }
            return $a/$b;
        }
        function calculate($a,$b,$operation){
            switch ($operation){
                case 'add';
                return add($a,$b);
                case 'sub';
                return sub($a,$b);
                case 'multi';
                return multi($a,$b);
                case 'div';
                return div($a,$b);
                default:
                return "Invalid Operation";
            }
        }
    ?>
</body>
</html>