<?php
include 'config.php';

if ($_POST) {
    $name = $_POST['name'];
    $price = $_POST['price'];

    $sql = "INSERT INTO products (name, price) VALUES ('$name', '$price')";
    $conn->query($sql);

    header("Location: index.php");
}
?>

<form method="POST">
  Name: <input name="name"><br>
  Price: <input name="price"><br>
  <button type="submit">Save</button>
</form>