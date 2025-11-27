<?php
$membership = 'yes';

$offer = match($membership){
    'yes' => 'Welcome! Your purchase comes with 50% discount.',
    'no' => 'Hello customer! What would you like to purchase today?',
    default => 'Hello! Come register with us for a 50% discount on every purchase.'
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Home</title>
</head>
<body>
    <?php include 'header.php'; ?>
    <h1>Welcome to the Mercury Drug Store!</h1>
    <h2>"NAKASISIGURO GAMOT AY LAGING BAGO"</h2>
    <p>Do you have a Suki Card? (yes/no): <?= $membership ?></p>
    <p><?= $offer ?></p>
</body>
<footer>
    <?php include 'Extra/footer.php'; ?>
</footer>
</html>