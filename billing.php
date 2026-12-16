<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Billing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Billing</h1>

<form method="POST">
    <input type="text" name="product" placeholder="Product Name">
    <input type="text" name="price" placeholder="Price">
    <input type="text" name="qty" placeholder="Quantity">
    <button name="calc">Generate Bill</button>
</form>

<?php
if(isset($_POST['calc'])){
    $price = $_POST['price'];
    $qty = $_POST['qty'];
    $total = $price * $qty;

    echo "<h2>Total: ₹ $total</h2>";
}
?>

</div>
</body>
</html>