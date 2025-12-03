<?php
$products = [
    "Dark Chocolate" => 2,
    "Chocolate" => 3.25,
    "White Chocolate" => 3
];

$total = 0;
$count = count($products);
foreach ($products as $price) {
    $total += $price;
}
$average = $total / $count;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Chocolate List</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav>
        <a href = "index.php">HOME</a>
        <a href = "product.php">PRODUCT</a>
    </nav>

<?php include 'header.php'; ?>

<div class="content">
    <h2>Candy Price List</h2>
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Price ($)</th>
                <th>Category</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $item => $price): ?>
                <tr>
                    <td><?= $item ?></td>
                    <td><?= number_format($price, 2) ?></td>
                    <td>
                        <?php
                        if ($price >= 4) {
                            echo "Premium ";
                        } elseif ($price >= 3) {
                            echo "Mid ";
                        } else {
                            echo "Affordable ";
                        }
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td><strong>Average Price</strong></td>
                <td colspan="2">$<?= number_format($average, 2) ?></td>
            </tr>
        </tbody>
    </table>
</div>

<?php include ('include/footer.php'); ?>
</body>
</html>
