<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <input type="text" name="Name" placeholder="Enter Name">
        <input type="text" name="age" placeholder="Enter Age">
        <input type="submit" Name="Save">
    </form>
</body>

</html>

<?php
echo "hello";
$name = "";
$securedName = "";
// echo "<pre>";
// print_r($_SERVER); 
// echo "</pre>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['Name'];
    $securedName = md5($name, true);
}
echo $name;
echo "<br>";
echo $securedName;
?>