<?php
$name = 'Rainier';
$greeting = 'Welcome';

if ($name !== '') {
    $greeting = 'Welcome back, ' .$name;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candy Store</title>
    <link rel="stylesheet" href="css/styles.css">

</head>
<body>
    <?php include 'header.php';?>

    <h2><?= $greeting ?></h2>

    <?php include 'footer.php';?>
</body>
</html>