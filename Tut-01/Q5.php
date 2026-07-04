<?php
function staticDemo() {
static $count = 0;
$count++;
echo "Static count: $count<br>";
}
echo "Static Variable will change in between calls:<br>";
staticDemo();
staticDemo();
staticDemo();
?>
