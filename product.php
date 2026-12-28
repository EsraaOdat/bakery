<?php
// READ: show one product
include "includes/db.php";

// Read the product id from the URL. Example: product.php?id=5
// No id in the URL: go back to the list
if (!isset($_GET["id"])) {
  header("Location: products.php");
  exit;
}
$id = $_GET["id"];

$sql = "SELECT * FROM products WHERE id = ?";
$query = $db->prepare($sql);
$query->execute([$id]);
$product = $query->fetch(); // false if there is no product with this id

$title = "Product Details";
include "includes/header.php";
?>

    <?php if (!$product) { ?>
      <h1>Product not found</h1>
    <?php } else { ?>

      <article class="row">
        <img src="images/<?php echo htmlspecialchars($product["image"]); ?>" alt="<?php echo htmlspecialchars($product["name"]); ?>">
        <div>
          <h1><?php echo htmlspecialchars($product["name"]); ?></h1>
          <p class="price"><?php echo $product["price"]; ?> JOD</p>
          <p><?php echo htmlspecialchars($product["description"]); ?></p>

          <?php if ($product["stock"] > 0) { ?>
            <p>In stock: <?php echo $product["stock"]; ?></p>
            <form action="cart-add.php" method="post">
              <input type="hidden" name="id" value="<?php echo $product["id"]; ?>">
              <label for="quantity">Quantity</label>
              <input type="number" id="quantity" name="quantity" min="1" value="1">
              <br>
              <button class="button" type="submit">Add to Cart</button>
            </form>
          <?php } else { ?>
            <p>Out of stock</p>
          <?php } ?>
        </div>
      </article>

    <?php } ?>

    <p><a href="products.php">Back to products</a></p>

<?php include "includes/footer.php"; ?>
