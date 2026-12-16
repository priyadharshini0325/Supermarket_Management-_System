<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Products</h1>

<form method="POST">
    <input type="text" name="name" placeholder="Product Name" required>
    <input type="text" name="price" placeholder="Price" required>
    <input type="text" name="quantity" placeholder="Quantity" required>
    <button name="add">Add</button>
</form>

<?php
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];

    $conn->query("INSERT INTO products (name, price, quantity) 
                  VALUES ('$name','$price','$qty')");
}

$result = $conn->query("SELECT * FROM products");
?>

<table>
<tr><th>ID</th><th>Name</th><th>Price</th><th>Qty</th></tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['price'] ?></td>
<td><?= $row['quantity'] ?></td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>