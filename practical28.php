<?php
//create an array
$fruits=["Apple","Banana","Mango","orange","Grapes"];
//value to search
$search="Mango";
echo"Array Elements:<br>";
print_r($fruits);
echo"<br><br>Searching for:$search<br><br>";
//check if value exists
if(in_array($search,$fruits)){
    echo"$search exists in the array.";
}
else{
    echo"$search does not exist in the array.";
}
?>