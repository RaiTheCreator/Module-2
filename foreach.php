<?php
$products = [
    'Chocolate' => 1.59,
    'Mint' => 2.00,
    'Cookies and Cream' => 3.00,
    'Matcha' => 1.99,
    'Dark Mocha' => 2.59,
    'Cup' => 1.00,
    'Cone' => 3.00,
    'Family' => 10.00,
    
];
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

    <h2>Price List</h2>
    <table>
        <tr>
            <th>Item</th>
            <th>Price</th>
        </tr>
        <?php foreach ($products as $item => $price) { ?>
            <tr>
                <td><?= $item ?></td>
                <td><?= $price ?></td>
            </tr>
        <?php } ?>
    </table>
    <?php include 'footer.php';?>
</body>
</html>