<?php
$countries =[
    "India" => "New Delhi ",
    "USA"  => "Washington D.C",
    "France" => "Paris"
];
$key = "USA";
if(array_key_exists($key,$countries)){
    echo "$key exists in the array\n";
}
else{
    echo "$key does not exists in the array\n";
}
?>