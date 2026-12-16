<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Customers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Customers</h1>

<form method="POST">
    <input type="text" name="name" placeholder="Customer Name" required>
    <input type="text" name="phone" placeholder="Phone" required>
    <button name="add">Add</button>
</form>

<?php
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];

    $conn->query("INSERT INTO customers (name, phone) 
                  VALUES ('$name','$phone')");
}

$result = $conn->query("SELECT * FROM customers");
?>

<table>
<tr><th>ID</th><th>Name</th><th>Phone</th></tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['phone'] ?></td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>