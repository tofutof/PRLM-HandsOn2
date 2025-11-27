<?php
$price = 200;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width-device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Mercury Drug - Products</title>
</head>
<body>
    <?php include 'header.php'; ?>
    <h2>Price Estimate for Multiple Medicine Boxes:</h2>
    <p><?php
for ($x = 1; $x <= 5; $x++) {
    echo $x;
    echo ' box(es) of pain relievers cost Php';
    echo $price * $x;
    echo '<br>';
}
?> </p>
</body>
<footer>
    <?php include 'Extra/footer.php'; ?>
</footer>
</html>
