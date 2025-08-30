<?php
$num=array(5,6,7,8,9,10);
echo"Original Array";
print_r($num);
echo "<br>";
sort($num);
echo "Ascending(values)";
print_r($num);
echo"<br>";
rsort($num);
echo"Descending(values)";
print_r($num);
?>