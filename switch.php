<?php
$amount = 3;

switch ($amount) {
    case ($amount <= 2):
        $message = 'Thank you for shopping medicines at our store!';
        break;
    case ($amount >= 3):
        $message = 'Enjoy the 25% Senior/PWD discount applied. <br>Thank you for shopping medications at our store! Proceed to checkout';
        break;
    case ($amount >= 5):
        $message = 'Enjoy the 40% bulk purchase discount. Thank you for shopping healthcare products at our store! Proceed to checkout';
        break;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Mercury Drug - Cart</title>
</head>
<body>
    <?php include 'header.php'; ?>
    <h2><img src="img/cart.png" width="25px">Amounts of Healthcare Products in Cart: <?= $amount; ?></h2>
    <p><?= $message ?></p>
</body>
<footer>
    <?php include 'Extra/footer.php'; ?>
</footer>
</html>

