<?php
$countries=[
    "India" => "New Delhi",
    "USA" =>  "Washington D.C.",
    "France" => "Paris"
];
$capital = "Paris";
$country = array_search($capital,$countries);
if($country !== false){
    echo "capital $capital is in $country\n";
}
else{
    echo "Capital $capital not found\n";
}
?>