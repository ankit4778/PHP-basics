<?php
$name = $email = $file = $gender = $err = $img_src = '';

if ($_REQUEST['submit']) {
    $name = $_REQUEST['name'];
    $email = $_REQUEST['email'];
    $file = $_FILES['image'];
    $gender = $_REQUEST['gender'];
}

if (!empty($file)) {
    $fileData = file_get_contents($file['tmp_name']);
    $img_src = base64_encode($fileData);
} else
    $img_src = '£';
function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div style="height: 100px; width:100px; overflow:hidden">
        <img src="<?php echo "data:image/png;base64, " . $img_src ?>" style="object-fit:contain; height: 100%; width:100%;" alt="">
    </div>
</body>

</html>