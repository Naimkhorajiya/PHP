<?php
$student = array(
    array("Krina", "BTech Student", 18),
    array("Niva", "Medical Student", 13),
    array("Meena", "School Student", 2),
    array("Priya", "School Student", 15)
);

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Name of Student</th><th>Branch of Student</th><th>Age of Student</th></tr>";

for($i = 0; $i <  count($student); $i++) {
    echo "<tr>";
  
    for($j = 0; $j < count(  $student[$i]); $j++) {
        echo "<td>" . $student[$i][$j] . "</td>";
    }
    echo "</tr>";
}

echo "</table>";
?>