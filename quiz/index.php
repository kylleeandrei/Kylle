<?php
$username = "Kylle Andrei";
$greeting = "Hello, " . $username;
$offer = ["Chocolate", 5,15,10];
$usual_price = 15;
$offer_price = 10;
$saving = $offer[2] - $offer[3];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale-1.0">
    <title>DOCUMENT</title>
     <link rel="stylesheet" href="styles.css">
</head>
<body>
        <nav>
        <a href = "index.php">HOME</a>
        <a href = "product.php">PRODUCT</a>
    </nav>
    <h1>The Chocolate Store</h1>
    <h2>MULTI-BUY OFFER</h2>
    <P>Hello, <?= $username ?></p>
    <p>Buy <?= $offer[1] ?> packs of <?= $offer[0]?> for $</p> <?=
    $offer_price ?> </p>
    <p>Usual price $<?= $usual_price?></p>
    <p></p>
</body>

<?php include ('include/footer.php'); ?>
</html>



