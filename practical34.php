<?php
$fruits =[
    "Apple" => 50,
    "Banana" => 30,
    "Cherry" => 70
];
asort($fruits);
echo "Sorted by values:\n";
print_r($fruits);
ksort($fruits);
echo"Sorted by keys:\n";
print_r($fruits);
?>