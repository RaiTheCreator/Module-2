<?php

$icecream = "Cone";

$offer = match($icecream) {
    "Cone" => "$3",
    "Cup" => "$1",
    "Family Size" => "$10",
    default => "You did not purchase anything.",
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

    <h2>Icecream: <?= $icecream ?></h2>
    <p>Total: <?= $offer ?></p>

    <?php include 'footer.php';?>
</body>
</html>