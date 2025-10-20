<?php
$image = '';
if (isset($_FILES['image'])) {
    if ($_FILES['image']['size'] > 329000) {
        echo "file size is large";
    } else {
        echo "<pre>";
        print_r($_FILES);
        echo "</pre>";
        $image = base64_encode(file_get_contents($_FILES['image']['tmp_name']));
    }
}

echo $image;
// echo "image";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="file" name="image" id="">
        <input type="submit" name="save" id="">
    </form>

    <div style="height:200px; width: 200px;">
        <img src="<?php echo 'data:image/jpeg;base64, '.$image ?>" alt="image">
    </div>
</body>

</html>