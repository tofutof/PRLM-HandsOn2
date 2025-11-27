<?php
$store_name = 'Mercury Drug Store';
$store_phone = '(+63) 123 456 7890';
$store_email = 'customer.service@mercurydrug.com';
$store_address = 'G/F SJH Building, Angeles City, Philippines';

// Assume 1 is Open, 0 is Closed
$is_open_24_7 = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width-device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Contact Us - <?= $store_name ?></title>
</head>
<body>
    <?php include 'header.php'; ?>

    <h1>Get In Touch with Mercury Drug!</h1>

    <h1>Store Status Update:</h1>
    <p><?php
if ($is_open_24_7 == 1) {
    echo 'Great news! Our main branch is currently **open 24/7**. We are here to serve your health needs anytime.';
} else {
    echo 'Our current operating hours are 7:00 AM to 10:00 PM. Please call during those times for immediate assistance.';
}
?> </p>

    <div class="contact-info">
        <h2>Our Main Office</h2>
        <p><strong>Address:</strong> <?= $store_address; ?></p>
    </div>

    <div class="contact-info">
        <h2>Call Us</h2>
        <p>For immediate assistance or prescription inquiries, please call us during business hours:</p>
        <p><strong>Phone:</strong> <a href="tel:<?= $store_phone; ?>"><?= $store_phone; ?></a></p>
    </div>

    <div class="contact-info">
        <h2>Send an Email</h2>
        <p>For general inquiries, feedback, or assistance with your online order:</p>
        <p><strong>Email:</strong> <a href="mailto:<?= $store_email; ?>"><?= $store_email; ?></a></p>
    </div>

    <p>We look forward to hearing from you and serving your healthcare needs!</p>

</body>
<footer>
    <?php include 'Extra/footer.php'; ?>
</footer>
</html>