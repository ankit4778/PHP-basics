<?php
function testInput($data){
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlentities($data);
    return $data;
}

$name = testInput($_REQUEST['Name']);
$age = testInput($_REQUEST['age']);

echo $name;
echo "<br>";
echo $age;
?>
