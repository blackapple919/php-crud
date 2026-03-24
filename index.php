<?php include 'config.php'; ?>

<a href="create.php">Add Product</a>

<table border="1">
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Price</th>
  <th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM products");

while($row = $result->fetch_assoc()){
?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['name'] ?></td>
  <td><?= $row['price'] ?></td>
  <td>
    <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
    <a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
  </td>
</tr>
<?php } ?>
echo "HELLO FROM GITHUB " . date("H:i:s");
</table>