<?php
$student=array("krina"=> 18, "Niva"=> 13, "Meena"=>6,"Priya"=>15);
echo"<table border='1' cellpading='5'cellpading='0'>";
echo"<tr><th>Name of student </th><th>age of student</th>
</tr>";
foreach($student as $name => $age)
{
    echo "<tr>";
    echo "<td>".$name."</td>";
    echo "<td>".$age."<td>";
    echo "<tr>";
}
echo"</table>";