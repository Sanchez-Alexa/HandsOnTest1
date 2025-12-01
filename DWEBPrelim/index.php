<?php
$username = "Alexa";
$greeting = "Hello, " . $username;
$offer = 20;
$usual_price = $offer * 6;
$offer_price = $offer * 6 - 5;
$saving = $usual_price - $offer_price;
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Brownies Store</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
        <h1>Brownies so Yummy</h1>
        <h2>WEEKEND SALE</h2>
        <p><?php echo $greeting?>!</p>
        <p>Buy 1 box (6pcs) of Classic Brownies for <?php echo $offer_price ?></p>
        <p>(usual price is <?php echo $usual_price?>) </p>
        <p class = 'button'>Save <?php echo $saving?></p>
    </body>
</html>