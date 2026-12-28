<?php
// READ: show all products
include "../includes/db.php";
include "../includes/admin-check.php";

// Get all products with the name of their category
$sql = "SELECT products.*, categories.name AS category
                       FROM products
                       JOIN categories ON products.category_id = categories.id
                       ORDER BY products.id";
$query = $db->prepare($sql);
$query->execute();
$products = $query->fetchAll();

$title = "Admin Products";
include "../includes/admin-header.php";
?>

    <h1>Products</h1>

    <?php if (isset($_GET["error"])) { ?>
      <p class="error">You cannot delete this product because it is in an order. You can change its stock to 0.</p>
    <?php } ?>

    <p><a class="button" href="product-add.php">Add a product</a></p>

    <div class="table-box">
      <table>
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Edit</th>
          <th>Delete</th>
        </tr>
        <?php foreach ($products as $product) { ?>
          <tr>
            <td><img src="../images/<?php echo htmlspecialchars($product["image"]); ?>" alt="" width="64"></td>
            <td><?php echo htmlspecialchars($product["name"]); ?></td>
            <td><?php echo htmlspecialchars($product["category"]); ?></td>
            <td><?php echo $product["price"]; ?> JOD</td>
            <td><?php echo $product["stock"]; ?></td>
            <td><a class="button" href="product-edit.php?id=<?php echo $product["id"]; ?>">Edit</a></td>
            <td>
              <form action="product-delete.php" method="post">
                <input type="hidden" name="id" value="<?php echo $product["id"]; ?>">
                <button class="button" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php } ?>
      </table>
    </div>

<?php include "../includes/admin-footer.php"; ?>
