<?php
$day = "Thursday";

switch ($day) {
    case "Monday":
        $offer = "20% off chocolate";
        break;
    case "Tuesday":
        $offer = "20% off mints";
        break;
    case "Wednesday":
        $offer = "15% off matcha";
        break;
    case "Thursday":
        $offer = "15% off cookies and cream";
        break;
    case "Friday":
        $offer = "20% off dark mocha";
        break;
    default:
        $offer = "Sorry, we're closed today";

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

    <h2>Offers on <?= $day ?>:</h2>
    <p><?= $offer ?></p>

    <?php include 'footer.php';?>
</body>
</html>