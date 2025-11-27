<?php
$medecine = 3;
$price = 30;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width-device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Mercury Drug - Checkout</title>
</head>
<body>
    <?php include 'header.php'; ?>
    <h2>Official Receipt / Itemized Listing:</h2>
    <p><?php
do {
    echo $medecine;
    echo ' of Pain Medicine cost Php';
    echo $medecine * $price;
    echo '<br>';
    $medecine--;
} while ($medecine > 0);
?> </p>
</body>
<footer>
    <?php include 'Extra/footer.php'; ?>
</footer>
</html>