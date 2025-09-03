<?php
//store numbers in an array
$numbers=[45,12,89,33,7,60];
echo"Original Array:<br>";
print_r($numbers);
//Sort in Ascending order
sort($numbers);
echo"<br><br>Array in ascending order(using sort()):<br>";
print_r($numbers);
//sort in Descending order
rsort($numbers);
echo"<br><br>Array in Descending order(using rsort()):<br>";
print_r($numbers);
?>