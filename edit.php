<?php
include 'config.php';

$id = $_GET['id'];

if ($_POST) {
    $name = $_POST['name'];
    $price = $_POST['price'];

    $conn->query("UPDATE products SET name='$name', price='$price' WHERE id=$id");
    header("Location: index.php");
}

$result = $conn->query("SELECT * FROM products WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form method="POST">
  Name: <input name="name" value="<?= $row['name'] ?>"><br>
  Price: <input name="price" value="<?= $row['price'] ?>"><br>
  <button type="submit">Update</button>
</form>