<?php
$pack_num = 1;
$prices = 1.99;

$inclusion = ['Chocolate', 'Icecream Cone']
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
    
    <h2>PACKS:</h2>
    <p>
    <?php
    while ($pack_num <= 5){
        echo 'Package ' .$pack_num. ': ';
        echo $prices * $pack_num;
        echo '<br>';
        foreach ($inclusion as $item) {
            echo $pack_num. " ". $item. "<br>";
        }
        echo '<br>';
        $pack_num++;
    }
    ?>
    </p>

    <?php include 'footer.php';?>
</body>
</html>