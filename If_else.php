<?php
$store_name = 'Mercury Drug Store';
$founding_year = 1945;
$mission = 'To provide quality and affordable medicines and healthcare products to every Filipino.';
$founder = 'Mariano Que';
$target_year = 1950;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width-device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>About Us - <?= $store_name ?></title>
</head>
<body>
    <?php include 'header.php'; ?>

    <h1>Our Story and Commitment to Health</h1>

    <h2>Welcome to <?= $store_name ?>, your trusted partner in health and wellness for over seven decades.</h2>

    <h2>A Legacy of Service</h2>
    <p>Our journey began in the Philippines in <?= $founding_year; ?> with our visionary founder, <?= $founder; ?>. Starting with a single pushcart, the goal was simple: to ensure that life-saving medicines were accessible to everyone.</p>

    <p><?php
if ($founding_year < $target_year) {
    echo 'Having been established before ' . $target_year . ', we proudly represent a historical institution dedicated to public health, surviving and serving through many eras.';
} else {
    echo 'Founded relatively recently, we have rapidly expanded our network using modern logistics to serve communities nationwide.';
}
?> </p>

    <h2>Our Core Mission</h2>
    <p>Today, with hundreds of branches nationwide, we continue to fulfill our mission:</p>
    <p><?= $mission; ?></p>

    <h2>More Than Just a Drugstore</h2>
    <p>We are committed to maintaining the highest standards of quality, safety, and customer care. When you choose Mercury Drug, you are choosing reliability, compassion, and a commitment to your family's health.</p>

    <p>Thank you for letting us serve the nation, Makakasiguro na ang gamot ay laging bago!</p>

</body>
<footer>
    <?php include 'Extra/footer.php'; ?>
</footer>
</html>